<?php

namespace Tests\Feature;

use App\Models\CronMonitor;
use App\Models\ManagedSystem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LikhaHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_and_downloads_render(): void
    {
        $system = ManagedSystem::create([
            'name' => 'LikhaPOS',
            'slug' => 'likhapos',
            'category' => 'Retail POS',
            'base_url' => 'https://pos.likhatechnologies.online',
            'health_url' => 'https://pos.likhatechnologies.online/up',
            'is_public' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('LikhaPOS');
        $this->get('/downloads')->assertOk()->assertSee('Software Downloads Center');
        $this->get('/systems/' . $system->slug)->assertOk()->assertSee('LikhaPOS');
        $this->getJson('/api/v1/status')->assertOk()->assertJsonPath('overall_status', 'operational');
    }

    public function test_telemetry_error_backup_and_cron_apis(): void
    {
        $system = ManagedSystem::create([
            'name' => 'LikhaPOS',
            'slug' => 'likhapos',
            'category' => 'Retail POS',
            'base_url' => 'https://pos.likhatechnologies.online',
            'health_url' => 'https://pos.likhatechnologies.online/up',
        ]);

        // Unauthenticated rejected
        $this->postJson('/api/v1/telemetry/heartbeat', [])->assertStatus(401);

        // Heartbeat with full server + DB + SaaS metrics
        $this->postJson('/api/v1/telemetry/heartbeat', [
            'active_tenants' => 25,
            'total_users' => 110,
            'online_terminals' => 34,
            'daily_transactions' => 890,
            'daily_revenue' => 450000.50,
            'disk_used_pct' => 45.2,
            'memory_used_pct' => 61.0,
            'db_connections' => 14,
            'db_size_mb' => 512.8,
            'failed_jobs' => 0,
            'active_app_versions' => ['windows_exe' => ['1.0.0' => 12], 'android_apk' => ['1.0.0' => 22]],
        ], ['X-Likha-Key' => $system->telemetry_api_key])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Error/crash reporting + grouping
        $payload = [
            'platform' => 'android_apk',
            'app_version' => '1.0.0',
            'level' => 'crash',
            'exception_class' => 'SQLiteException',
            'message' => 'Database locked during offline sync',
        ];
        $this->postJson('/api/v1/telemetry/error', $payload, ['X-Likha-Key' => $system->telemetry_api_key])
            ->assertCreated()
            ->assertJsonPath('occurrences', 1);
        $this->postJson('/api/v1/telemetry/error', $payload, ['X-Likha-Key' => $system->telemetry_api_key])
            ->assertCreated()
            ->assertJsonPath('occurrences', 2);

        // Backup log
        $this->postJson('/api/v1/telemetry/backup', [
            'backup_type' => 'database',
            'storage_disk' => 's3',
            'file_name' => 'likhapos_2026.sql.gz',
            'size_mb' => 128.4,
            'duration_seconds' => 18,
            'status' => 'success',
        ], ['X-Likha-Key' => $system->telemetry_api_key])
            ->assertCreated()
            ->assertJsonPath('ok', true);

        // Cron ping
        $cron = CronMonitor::create([
            'managed_system_id' => $system->id,
            'name' => 'Nightly Backup',
            'schedule_expression' => '0 2 * * *',
            'expected_interval_minutes' => 1440,
            'grace_minutes' => 30,
        ]);

        $this->getJson('/api/v1/cron/' . $cron->ping_token . '/ping?status=ok&duration_ms=420')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_admin_dashboard_and_release_upload_download_flow(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $system = ManagedSystem::create([
            'name' => 'LikhaPOS',
            'slug' => 'likhapos',
            'category' => 'Retail POS',
            'base_url' => 'https://pos.likhatechnologies.online',
            'health_url' => 'https://pos.likhatechnologies.online/up',
        ]);

        // Guest redirected to login
        $this->get('/admin')->assertRedirect('/login');

        // Authenticated admin pages render cleanly
        $this->actingAs($user)->get('/admin')->assertOk()->assertSee('Likha Hub Command Center');
        $this->actingAs($user)->get('/admin/systems')->assertOk();
        $this->actingAs($user)->get('/admin/systems/' . $system->id)->assertOk();
        $this->actingAs($user)->get('/admin/releases')->assertOk();
        $this->actingAs($user)->get('/admin/incidents')->assertOk();
        $this->actingAs($user)->get('/admin/infrastructure')->assertOk();

        // Upload an .exe release
        $file = UploadedFile::fake()->create('LikhaPOS-Setup-1.0.1.exe', 100);
        $this->actingAs($user)->post('/admin/releases', [
            'managed_system_id' => $system->id,
            'platform' => 'windows_exe',
            'version' => '1.0.1',
            'build_number' => 2,
            'release_notes' => 'Test Windows build',
            'is_latest' => '1',
            'is_public' => '1',
            'binary' => $file,
        ])->assertRedirect();

        // Latest release API reports update available for older version
        $this->getJson('/api/v1/systems/likhapos/releases/latest?platform=windows_exe&current_version=1.0.0')
            ->assertOk()
            ->assertJsonPath('releases.0.version', '1.0.1')
            ->assertJsonPath('releases.0.update_available', true);

        // Add external link (.apk) release without uploading a binary
        $this->actingAs($user)->post('/admin/releases', [
            'managed_system_id' => $system->id,
            'platform' => 'android_apk',
            'version' => '1.0.2',
            'build_number' => 3,
            'external_url' => 'https://downloads.likhatechnologies.online/LikhaPOS-v1.0.2.apk',
            'file_size_mb' => 38.5,
            'is_latest' => '1',
            'is_public' => '1',
        ])->assertRedirect();

        $apkRelease = \App\Models\SoftwareRelease::where('platform', 'android_apk')->firstOrFail();
        $this->get('/downloads/' . $apkRelease->id . '/file')
            ->assertRedirect('https://downloads.likhatechnologies.online/LikhaPOS-v1.0.2.apk');
        $this->assertEquals(1, $apkRelease->fresh()->download_count);
    }

    public function test_google_oauth_login_redirects_and_authenticates_whitelisted_user(): void
    {
        config()->set('services.google.client_id', 'test-client-id');
        config()->set('services.google.client_secret', 'test-secret');
        config()->set('services.google.allowed_emails', ['dytech98@gmail.com']);

        $this->get('/login')->assertOk()->assertSee('Continue with Google');

        $redirect = $this->get('/auth/google');
        $redirect->assertRedirect();
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', (string) $redirect->headers->get('Location'));

        \Illuminate\Support\Facades\Http::fake([
            'https://oauth2.googleapis.com/token' => \Illuminate\Support\Facades\Http::response([
                'access_token' => 'fake-google-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => \Illuminate\Support\Facades\Http::response([
                'sub' => 'google-123456',
                'email' => 'dytech98@gmail.com',
                'name' => 'Likha Founder',
                'email_verified' => true,
            ], 200),
        ]);

        $this->withSession(['google_oauth_state' => 'state-xyz'])
            ->get('/auth/google/callback?state=state-xyz&code=auth-code-123')
            ->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'dytech98@gmail.com',
            'google_id' => 'google-123456',
        ]);
    }

    public function test_subsystem_sso_jump_and_live_transactions_viewer(): void
    {
        $user = User::factory()->create(['email' => 'founder@likhatechnologies.online']);
        $system = ManagedSystem::create([
            'name' => 'LikhaPOS',
            'slug' => 'likhapos',
            'category' => 'Retail POS',
            'base_url' => 'https://pos.likhatechnologies.online',
            'health_url' => 'https://pos.likhatechnologies.online/up',
        ]);

        // 1-click SSO jump generates HMAC-signed redirect URL
        $sso = $this->actingAs($user)->get('/admin/systems/' . $system->id . '/sso');
        $sso->assertRedirect();
        $location = (string) $sso->headers->get('Location');
        $this->assertStringContainsString('https://pos.likhatechnologies.online/auth/likha-sso?', $location);
        parse_str((string) parse_url($location, PHP_URL_QUERY), $q);
        $expectedSig = hash_hmac('sha256', "{$q['email']}|{$q['ts']}|{$q['nonce']}", $system->telemetry_api_key);
        $this->assertSame($expectedSig, $q['sig']);

        // Live Transactions Viewer fetches via X-Likha-Key
        \Illuminate\Support\Facades\Http::fake([
            'https://pos.likhatechnologies.online/api/likha-monitor/transactions*' => \Illuminate\Support\Facades\Http::response([
                'ok' => true,
                'summary' => [
                    'today_revenue' => 12500.50,
                    'today_transactions' => 18,
                    'revenue_30d' => 350000,
                    'active_tenants' => 9,
                    'total_users' => 42,
                ],
                'tenants' => [['id' => 1, 'name' => 'JM Store']],
                'transactions' => [[
                    'reference' => 'INV-2026-001',
                    'tenant' => 'JM Store',
                    'cashier' => 'Maria',
                    'payment_method' => 'cash',
                    'status' => 'completed',
                    'amount' => 450.00,
                    'date' => '2026-12-12 20:00:00',
                ]],
            ], 200),
        ]);

        $this->actingAs($user)
            ->get('/admin/systems/' . $system->id . '/live-transactions')
            ->assertOk()
            ->assertSee('INV-2026-001')
            ->assertSee('JM Store')
            ->assertSee('12,500.50');
    }

    public function test_google_play_compliance_pages_and_account_deletion_submission(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/terms')->assertOk()->assertSee('Terms of Service');
        $this->get('/support')->assertOk()->assertSee('App Support Center');
        $this->get('/account-deletion')->assertOk()->assertSee('Account & Data Deletion');

        $this->postJson('/account-deletion', [
            'app_name' => 'LikhaPOS (Android / Windows / Web)',
            'email' => 'store.owner@example.com',
            'store_or_org' => 'Test Store',
            'deletion_scope' => 'full_account',
            'reason' => 'Closing store',
        ])->assertOk()->assertJsonPath('ok', true);

        $this->assertDatabaseHas('client_inquiries', [
            'contact' => 'store.owner@example.com',
            'status' => 'new',
        ]);
    }
}
