<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BackupLog;
use App\Models\CronMonitor;
use App\Models\ErrorLog;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use App\Models\SystemIncident;
use App\Models\SystemTelemetry;
use App\Services\AlertDispatcherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelemetryController extends Controller
{
    public function __construct(protected AlertDispatcherService $alerts)
    {
    }

    public function publicStatus(): JsonResponse
    {
        $systems = ManagedSystem::where('is_public', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (ManagedSystem $s) => [
                'name' => $s->name,
                'slug' => $s->slug,
                'category' => $s->category,
                'status' => $s->status,
                'uptime_30d' => $s->uptime_30d,
                'last_response_ms' => $s->last_response_ms,
                'last_checked_at' => optional($s->last_checked_at)->toIso8601String(),
                'ssl_days_remaining' => $s->sslDaysRemaining(),
                'base_url' => $s->base_url,
            ]);

        $overall = 'operational';
        if ($systems->contains(fn ($s) => $s['status'] === 'down')) {
            $overall = 'outage';
        } elseif ($systems->contains(fn ($s) => in_array($s['status'], ['degraded', 'maintenance'], true))) {
            $overall = 'degraded';
        }

        return response()->json([
            'overall_status' => $overall,
            'checked_at' => now()->toIso8601String(),
            'systems' => $systems,
        ]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $system = $this->authenticateSystem($request);
        if (!$system) {
            return response()->json(['message' => 'Invalid or missing X-Likha-Key header.'], 401);
        }

        $data = $request->validate([
            'active_tenants' => ['nullable', 'integer', 'min:0'],
            'total_users' => ['nullable', 'integer', 'min:0'],
            'online_terminals' => ['nullable', 'integer', 'min:0'],
            'daily_transactions' => ['nullable', 'integer', 'min:0'],
            'daily_revenue' => ['nullable', 'numeric', 'min:0'],
            'active_subscriptions' => ['nullable', 'integer', 'min:0'],
            'expiring_soon_count' => ['nullable', 'integer', 'min:0'],
            'queue_pending' => ['nullable', 'integer', 'min:0'],
            'failed_jobs' => ['nullable', 'integer', 'min:0'],
            'disk_used_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'memory_used_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cpu_load' => ['nullable', 'numeric', 'min:0'],
            'db_connections' => ['nullable', 'integer', 'min:0'],
            'db_size_mb' => ['nullable', 'numeric', 'min:0'],
            'db_slow_queries' => ['nullable', 'integer', 'min:0'],
            'cache_hit_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'last_backup_at' => ['nullable', 'date'],
            'last_backup_size_mb' => ['nullable', 'numeric', 'min:0'],
            'last_backup_status' => ['nullable', 'in:ok,warning,failed'],
            'php_version' => ['nullable', 'string', 'max:32'],
            'laravel_version' => ['nullable', 'string', 'max:32'],
            'app_version' => ['nullable', 'string', 'max:40'],
            'active_app_versions' => ['nullable', 'array'],
            'extra_metrics' => ['nullable', 'array'],
        ]);

        $record = SystemTelemetry::create([
            'managed_system_id' => $system->id,
            'active_tenants' => (int) ($data['active_tenants'] ?? 0),
            'total_users' => (int) ($data['total_users'] ?? 0),
            'online_terminals' => (int) ($data['online_terminals'] ?? 0),
            'daily_transactions' => (int) ($data['daily_transactions'] ?? 0),
            'daily_revenue' => (float) ($data['daily_revenue'] ?? 0),
            'active_subscriptions' => (int) ($data['active_subscriptions'] ?? 0),
            'expiring_soon_count' => (int) ($data['expiring_soon_count'] ?? 0),
            'queue_pending' => (int) ($data['queue_pending'] ?? 0),
            'failed_jobs' => (int) ($data['failed_jobs'] ?? 0),
            'disk_used_pct' => $data['disk_used_pct'] ?? null,
            'memory_used_pct' => $data['memory_used_pct'] ?? null,
            'cpu_load' => $data['cpu_load'] ?? null,
            'db_connections' => $data['db_connections'] ?? null,
            'db_size_mb' => $data['db_size_mb'] ?? null,
            'db_slow_queries' => (int) ($data['db_slow_queries'] ?? 0),
            'cache_hit_rate' => $data['cache_hit_rate'] ?? null,
            'last_backup_at' => $data['last_backup_at'] ?? null,
            'last_backup_size_mb' => $data['last_backup_size_mb'] ?? null,
            'last_backup_status' => $data['last_backup_status'] ?? null,
            'php_version' => $data['php_version'] ?? null,
            'laravel_version' => $data['laravel_version'] ?? null,
            'app_version' => $data['app_version'] ?? null,
            'active_app_versions' => $data['active_app_versions'] ?? null,
            'extra_metrics' => $data['extra_metrics'] ?? null,
            'reported_at' => now(),
        ]);

        // Auto-alert on high disk usage
        if (($data['disk_used_pct'] ?? 0) >= 85) {
            $severity = ($data['disk_used_pct'] ?? 0) >= 92 ? 'critical' : 'warning';
            $incident = SystemIncident::firstOrCreate(
                [
                    'managed_system_id' => $system->id,
                    'source' => 'server',
                    'status' => 'open',
                    'title' => "High disk usage on {$system->name}",
                ],
                [
                    'severity' => $severity,
                    'message' => "Disk usage reached {$data['disk_used_pct']}%.",
                ]
            );
            if ($incident->wasRecentlyCreated) {
                $this->alerts->dispatch($severity, $incident->title, $incident->message, $system);
            }
        }

        // Auto-alert on high memory usage
        if (($data['memory_used_pct'] ?? 0) >= 90) {
            $incident = SystemIncident::firstOrCreate(
                [
                    'managed_system_id' => $system->id,
                    'source' => 'server',
                    'status' => 'open',
                    'title' => "High memory usage on {$system->name}",
                ],
                [
                    'severity' => 'warning',
                    'message' => "Memory usage reached {$data['memory_used_pct']}%.",
                ]
            );
            if ($incident->wasRecentlyCreated) {
                $this->alerts->dispatch('warning', $incident->title, $incident->message, $system);
            }
        }

        // Auto-alert on failed jobs
        if (($data['failed_jobs'] ?? 0) > 0) {
            $incident = SystemIncident::firstOrCreate(
                [
                    'managed_system_id' => $system->id,
                    'source' => 'queue',
                    'status' => 'open',
                    'title' => "Failed background jobs on {$system->name}",
                ],
                [
                    'severity' => 'warning',
                    'message' => "{$data['failed_jobs']} failed job(s) reported.",
                ]
            );
            if ($incident->wasRecentlyCreated) {
                $this->alerts->dispatch('warning', $incident->title, $incident->message, $system);
            }
        }

        // Auto-alert on failed backup
        if (($data['last_backup_status'] ?? null) === 'failed') {
            $incident = SystemIncident::firstOrCreate(
                [
                    'managed_system_id' => $system->id,
                    'source' => 'backup',
                    'status' => 'open',
                    'title' => "Backup failed on {$system->name}",
                ],
                [
                    'severity' => 'critical',
                    'message' => 'Latest reported backup status is FAILED.',
                ]
            );
            if ($incident->wasRecentlyCreated) {
                $this->alerts->dispatch('critical', $incident->title, $incident->message, $system);
            }
        }

        return response()->json([
            'ok' => true,
            'telemetry_id' => $record->id,
            'system' => $system->slug,
            'received_at' => $record->reported_at->toIso8601String(),
        ]);
    }

    public function reportIncident(Request $request): JsonResponse
    {
        $system = $this->authenticateSystem($request);
        if (!$system) {
            return response()->json(['message' => 'Invalid or missing X-Likha-Key header.'], 401);
        }

        $data = $request->validate([
            'severity' => ['nullable', 'in:info,warning,critical'],
            'source' => ['nullable', 'string', 'max:30'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:4000'],
            'context' => ['nullable', 'array'],
        ]);

        $severity = $data['severity'] ?? 'warning';
        $incident = SystemIncident::create([
            'managed_system_id' => $system->id,
            'severity' => $severity,
            'source' => $data['source'] ?? 'error_log',
            'title' => $data['title'],
            'message' => $data['message'] ?? null,
            'context' => $data['context'] ?? null,
            'status' => 'open',
        ]);

        $this->alerts->dispatch($severity, $incident->title, $incident->message ?? '', $system, $incident->context ?? []);

        return response()->json(['ok' => true, 'incident_id' => $incident->id], 201);
    }

    public function reportError(Request $request): JsonResponse
    {
        $system = $this->authenticateSystem($request);
        if (!$system) {
            return response()->json(['message' => 'Invalid or missing X-Likha-Key header.'], 401);
        }

        $data = $request->validate([
            'platform' => ['nullable', 'in:web,api,worker,windows_exe,android_apk'],
            'app_version' => ['nullable', 'string', 'max:40'],
            'level' => ['nullable', 'in:warning,error,critical,crash'],
            'exception_class' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:1000'],
            'file' => ['nullable', 'string', 'max:500'],
            'line' => ['nullable', 'integer', 'min:0'],
            'stack_trace' => ['nullable', 'string', 'max:30000'],
            'user_identifier' => ['nullable', 'string', 'max:120'],
            'device_info' => ['nullable', 'array'],
            'context' => ['nullable', 'array'],
        ]);

        $platform = $data['platform'] ?? 'web';
        $level = $data['level'] ?? 'error';
        $fingerprint = hash('sha256', implode('|', [
            $system->id,
            $platform,
            $data['exception_class'] ?? '',
            $data['file'] ?? '',
            (string) ($data['line'] ?? ''),
            mb_substr($data['message'], 0, 200),
        ]));

        $existing = ErrorLog::where('managed_system_id', $system->id)
            ->where('fingerprint', $fingerprint)
            ->where('status', '!=', 'resolved')
            ->first();

        if ($existing) {
            $existing->increment('occurrences');
            $existing->update([
                'last_seen_at' => now(),
                'app_version' => $data['app_version'] ?? $existing->app_version,
                'user_identifier' => $data['user_identifier'] ?? $existing->user_identifier,
                'device_info' => $data['device_info'] ?? $existing->device_info,
                'context' => $data['context'] ?? $existing->context,
            ]);
            $log = $existing;
        } else {
            $log = ErrorLog::create([
                'managed_system_id' => $system->id,
                'platform' => $platform,
                'app_version' => $data['app_version'] ?? null,
                'level' => $level,
                'exception_class' => $data['exception_class'] ?? null,
                'message' => $data['message'],
                'file' => $data['file'] ?? null,
                'line' => $data['line'] ?? null,
                'stack_trace' => $data['stack_trace'] ?? null,
                'fingerprint' => $fingerprint,
                'occurrences' => 1,
                'first_seen_at' => now(),
                'last_seen_at' => now(),
                'user_identifier' => $data['user_identifier'] ?? null,
                'device_info' => $data['device_info'] ?? null,
                'context' => $data['context'] ?? null,
                'status' => 'open',
            ]);

            if (in_array($level, ['critical', 'crash'], true)) {
                $this->alerts->dispatch(
                    'critical',
                    "[{$platform}] {$level}: " . mb_substr($data['message'], 0, 120),
                    ($data['exception_class'] ? "{$data['exception_class']}\n" : '') . $data['message'],
                    $system,
                    ['error_log_id' => $log->id, 'app_version' => $log->app_version]
                );
            }
        }

        return response()->json([
            'ok' => true,
            'error_log_id' => $log->id,
            'occurrences' => $log->occurrences,
        ], 201);
    }

    public function reportBackup(Request $request): JsonResponse
    {
        $system = $this->authenticateSystem($request);
        if (!$system) {
            return response()->json(['message' => 'Invalid or missing X-Likha-Key header.'], 401);
        }

        $data = $request->validate([
            'backup_type' => ['nullable', 'in:database,files,full'],
            'storage_disk' => ['nullable', 'string', 'max:60'],
            'file_name' => ['nullable', 'string', 'max:255'],
            'size_mb' => ['nullable', 'numeric', 'min:0'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:success,warning,failed'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'ran_at' => ['nullable', 'date'],
        ]);

        $backup = BackupLog::create([
            'managed_system_id' => $system->id,
            'backup_type' => $data['backup_type'] ?? 'database',
            'storage_disk' => $data['storage_disk'] ?? 'local',
            'file_name' => $data['file_name'] ?? null,
            'size_mb' => (float) ($data['size_mb'] ?? 0),
            'duration_seconds' => (int) ($data['duration_seconds'] ?? 0),
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'ran_at' => $data['ran_at'] ?? now(),
        ]);

        if ($data['status'] === 'failed') {
            $incident = SystemIncident::create([
                'managed_system_id' => $system->id,
                'severity' => 'critical',
                'source' => 'backup',
                'title' => "Backup failed ({$backup->backup_type}) on {$system->name}",
                'message' => $data['notes'] ?? 'Scheduled backup failed.',
                'context' => ['backup_log_id' => $backup->id, 'storage_disk' => $backup->storage_disk],
                'status' => 'open',
            ]);

            $this->alerts->dispatch('critical', $incident->title, $incident->message, $system);
        }

        return response()->json(['ok' => true, 'backup_log_id' => $backup->id], 201);
    }

    public function cronPing(Request $request, string $token): JsonResponse
    {
        $cron = CronMonitor::with('system')->where('ping_token', $token)->first();
        if (!$cron) {
            return response()->json(['message' => 'Unknown cron monitor token.'], 404);
        }

        $status = $request->input('status', 'ok');
        if (!in_array($status, ['ok', 'failed'], true)) {
            $status = 'ok';
        }

        $durationMs = $request->filled('duration_ms') ? (int) $request->input('duration_ms') : null;
        $output = $request->filled('output') ? mb_substr((string) $request->input('output'), 0, 4000) : null;

        $cron->update([
            'last_status' => $status,
            'last_ping_at' => now(),
            'last_duration_ms' => $durationMs,
            'last_output' => $output,
        ]);

        if ($status === 'failed') {
            $incident = SystemIncident::create([
                'managed_system_id' => $cron->managed_system_id,
                'severity' => 'critical',
                'source' => 'cron',
                'title' => "Cron job failed: {$cron->name}",
                'message' => $output ?: 'Cron job reported a failed run.',
                'context' => ['cron_monitor_id' => $cron->id, 'duration_ms' => $durationMs],
                'status' => 'open',
            ]);
            $this->alerts->dispatch('critical', $incident->title, $incident->message, $cron->system);
        } else {
            SystemIncident::where('managed_system_id', $cron->managed_system_id)
                ->where('source', 'cron')
                ->where('status', '!=', 'resolved')
                ->where('title', 'like', "%{$cron->name}%")
                ->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                ]);
        }

        return response()->json([
            'ok' => true,
            'cron' => $cron->name,
            'status' => $status,
            'pinged_at' => $cron->last_ping_at->toIso8601String(),
        ]);
    }

    public function latestReleases(Request $request, string $slug): JsonResponse
    {
        $system = ManagedSystem::where('slug', $slug)->where('is_public', true)->first();
        if (!$system) {
            return response()->json(['message' => 'System not found.'], 404);
        }

        $platformFilter = $request->query('platform');
        $currentVersion = $request->query('current_version');

        $query = SoftwareRelease::where('managed_system_id', $system->id)
            ->where('is_public', true)
            ->where('is_latest', true)
            ->orderBy('platform');

        if ($platformFilter) {
            $query->where('platform', $platformFilter);
        }

        $releases = $query->get()->map(function (SoftwareRelease $r) use ($currentVersion) {
            $updateAvailable = $currentVersion
                ? version_compare($r->version, ltrim((string) $currentVersion, 'vV'), '>')
                : null;

            return [
                'id' => $r->id,
                'platform' => $r->platform,
                'platform_label' => $r->platformLabel(),
                'version' => $r->version,
                'build_number' => $r->build_number,
                'file_name' => $r->file_name,
                'file_size_bytes' => $r->file_size_bytes,
                'file_size_formatted' => $r->formattedSize(),
                'sha256_checksum' => $r->sha256_checksum,
                'is_mandatory' => $r->is_mandatory,
                'update_available' => $updateAvailable,
                'release_notes' => $r->release_notes,
                'published_at' => optional($r->published_at)->toIso8601String(),
                'download_url' => route('downloads.file', $r),
            ];
        });

        return response()->json([
            'system' => $system->name,
            'slug' => $system->slug,
            'status' => $system->status,
            'releases' => $releases,
        ]);
    }

    protected function authenticateSystem(Request $request): ?ManagedSystem
    {
        $key = trim((string) $request->header('X-Likha-Key', ''));
        if ($key === '') {
            return null;
        }

        return ManagedSystem::where('telemetry_api_key', $key)->first();
    }
}
