<?php

namespace Database\Seeders;

use App\Models\CronMonitor;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@likhatechnologies.online'],
            [
                'name' => 'Likha Technologies Admin',
                'password' => Hash::make('LikhaAdmin2026!'),
            ]
        );

        $pos = ManagedSystem::updateOrCreate(
            ['slug' => 'likhapos'],
            [
                'name' => 'LikhaPOS',
                'category' => 'Retail & SaaS POS',
                'tagline' => 'Cloud, Windows Desktop & Mobile POS for Philippine Retail',
                'description' => 'Multi-tenant Point of Sale with offline SQLite sync, BIR-ready VAT & SC/PWD discounts, Utang/Suki ledger, barcode scanning, and shift cash management.',
                'base_url' => 'https://pos.likhatechnologies.online',
                'health_url' => 'https://pos.likhatechnologies.online/up',
                'status' => 'operational',
                'uptime_30d' => 99.95,
                'is_public' => true,
                'monitoring_enabled' => true,
                'accent_color' => '#1D4ED8',
                'sort_order' => 1,
            ]
        );

        CronMonitor::firstOrCreate(
            ['managed_system_id' => $pos->id, 'slug' => 'nightly-db-backup'],
            [
                'name' => 'Nightly Database Backup',
                'schedule_expression' => '0 2 * * *',
                'expected_interval_minutes' => 1440,
                'grace_minutes' => 30,
            ]
        );

        CronMonitor::firstOrCreate(
            ['managed_system_id' => $pos->id, 'slug' => 'subscription-expiry-sweep'],
            [
                'name' => 'Subscription Expiry Check',
                'schedule_expression' => '0 * * * *',
                'expected_interval_minutes' => 60,
                'grace_minutes' => 15,
            ]
        );

        // Register existing built Windows .exe and Android .apk if copied into storage/app/public/releases
        $exePath = 'releases/windows_exe/LikhaPOS-Setup-x64.exe';
        $fullExe = storage_path('app/public/' . $exePath);
        if (is_file($fullExe)) {
            SoftwareRelease::updateOrCreate(
                ['managed_system_id' => $pos->id, 'platform' => 'windows_exe', 'version' => '1.0.0'],
                [
                    'build_number' => 1,
                    'file_name' => 'LikhaPOS-Setup-x64.exe',
                    'file_path' => $exePath,
                    'file_size_bytes' => filesize($fullExe),
                    'sha256_checksum' => hash_file('sha256', $fullExe),
                    'release_notes' => 'Commercial Windows Desktop POS Terminal with offline SQLite sync, keyboard shortcuts, split payment, thermal printing, and quick customer registration.',
                    'is_latest' => true,
                    'is_mandatory' => false,
                    'is_public' => true,
                    'published_at' => now(),
                ]
            );
        }

        $apkPath = 'releases/android_apk/LikhaPOS-v1.0.0.apk';
        $fullApk = storage_path('app/public/' . $apkPath);
        if (is_file($fullApk)) {
            SoftwareRelease::updateOrCreate(
                ['managed_system_id' => $pos->id, 'platform' => 'android_apk', 'version' => '1.0.0'],
                [
                    'build_number' => 1,
                    'file_name' => 'LikhaPOS-v1.0.0.apk',
                    'file_path' => $apkPath,
                    'file_size_bytes' => filesize($fullApk),
                    'sha256_checksum' => hash_file('sha256', $fullApk),
                    'release_notes' => 'Official Android Mobile POS App with camera barcode scanner, offline SQLite sales queue, biometric lock, 90-day session, product photo capture, and X/Z-reading reports.',
                    'is_latest' => true,
                    'is_mandatory' => false,
                    'is_public' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
