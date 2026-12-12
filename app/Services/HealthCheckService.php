<?php

namespace App\Services;

use App\Models\CronMonitor;
use App\Models\HealthCheck;
use App\Models\ManagedSystem;
use App\Models\SystemIncident;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class HealthCheckService
{
    public function __construct(protected AlertDispatcherService $alerts)
    {
    }

    public function checkSystem(ManagedSystem $system): HealthCheck
    {
        $started = microtime(true);
        $statusCode = null;
        $isUp = false;
        $errorMessage = null;

        try {
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'LikhaMonitor/1.0 (+https://likhatechnologies.online)'])
                ->get($system->health_url);

            $statusCode = $response->status();
            $isUp = $statusCode >= 200 && $statusCode < 400;
            if (!$isUp) {
                $errorMessage = "HTTP {$statusCode} returned by health endpoint.";
            }
        } catch (\Throwable $e) {
            $isUp = false;
            $errorMessage = mb_substr($e->getMessage(), 0, 480);
        }

        $elapsedMs = (int) round((microtime(true) - $started) * 1000);
        [$sslValid, $sslExpiresAt] = $this->inspectSsl($system->base_url);

        $check = HealthCheck::create([
            'managed_system_id' => $system->id,
            'status_code' => $statusCode,
            'is_up' => $isUp,
            'response_time_ms' => $elapsedMs,
            'ssl_valid' => $sslValid,
            'ssl_expires_at' => $sslExpiresAt,
            'error_message' => $errorMessage,
            'checked_at' => now(),
        ]);

        // Recompute 30-day uptime percentage
        $total30d = HealthCheck::where('managed_system_id', $system->id)
            ->where('checked_at', '>=', now()->subDays(30))
            ->count();
        $up30d = HealthCheck::where('managed_system_id', $system->id)
            ->where('checked_at', '>=', now()->subDays(30))
            ->where('is_up', true)
            ->count();

        $uptime = $total30d > 0 ? round(($up30d / $total30d) * 100, 2) : ($isUp ? 100.0 : 0.0);

        $newStatus = $system->status === 'maintenance'
            ? 'maintenance'
            : (!$isUp ? 'down' : ($elapsedMs > 2500 ? 'degraded' : 'operational'));

        $system->update([
            'status' => $newStatus,
            'last_response_ms' => $elapsedMs,
            'last_checked_at' => now(),
            'ssl_expires_at' => $sslExpiresAt ?? $system->ssl_expires_at,
            'uptime_30d' => $uptime,
        ]);

        // Auto-open or auto-resolve uptime incidents
        if (!$isUp && $system->status !== 'maintenance') {
            $existingOpen = SystemIncident::where('managed_system_id', $system->id)
                ->where('source', 'uptime')
                ->where('status', '!=', 'resolved')
                ->first();

            if (!$existingOpen) {
                $incident = SystemIncident::create([
                    'managed_system_id' => $system->id,
                    'severity' => 'critical',
                    'source' => 'uptime',
                    'title' => "{$system->name} is unreachable",
                    'message' => $errorMessage ?: 'Health check failed.',
                    'context' => [
                        'health_url' => $system->health_url,
                        'status_code' => $statusCode,
                        'response_time_ms' => $elapsedMs,
                    ],
                    'status' => 'open',
                ]);

                $this->alerts->dispatch(
                    'critical',
                    $incident->title,
                    $incident->message,
                    $system,
                    $incident->context ?? []
                );
            }
        } elseif ($isUp) {
            $resolvedCount = SystemIncident::where('managed_system_id', $system->id)
                ->where('source', 'uptime')
                ->where('status', '!=', 'resolved')
                ->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                ]);

            if ($resolvedCount > 0) {
                $this->alerts->dispatch(
                    'info',
                    "{$system->name} recovered",
                    "Health check passed with HTTP {$statusCode} in {$elapsedMs}ms.",
                    $system
                );
            }
        }

        // SSL expiration warning (< 14 days)
        if ($sslExpiresAt && now()->diffInDays($sslExpiresAt, false) <= 14) {
            $sslOpen = SystemIncident::where('managed_system_id', $system->id)
                ->where('source', 'ssl')
                ->where('status', '!=', 'resolved')
                ->exists();

            if (!$sslOpen) {
                $daysLeft = (int) now()->diffInDays($sslExpiresAt, false);
                $severity = $daysLeft <= 3 ? 'critical' : 'warning';
                $msg = 'SSL certificate expires on ' . $sslExpiresAt->toDateString() . " ({$daysLeft} day(s) remaining).";

                SystemIncident::create([
                    'managed_system_id' => $system->id,
                    'severity' => $severity,
                    'source' => 'ssl',
                    'title' => "SSL certificate expiring soon on {$system->name}",
                    'message' => $msg,
                    'status' => 'open',
                ]);

                $this->alerts->dispatch($severity, "SSL Expiring: {$system->name}", $msg, $system);
            }
        }

        return $check;
    }

    public function checkAll(): int
    {
        $systems = ManagedSystem::where('monitoring_enabled', true)->get();
        foreach ($systems as $system) {
            $this->checkSystem($system);
        }

        return $systems->count();
    }

    public function checkStaleCrons(): int
    {
        $overdueCount = 0;
        $crons = CronMonitor::with('system')->where('is_enabled', true)->get();

        foreach ($crons as $cron) {
            if (!$cron->isOverdue()) {
                continue;
            }

            $overdueCount++;
            if ($cron->last_status !== 'late') {
                $cron->update(['last_status' => 'late']);
            }

            $exists = SystemIncident::where('managed_system_id', $cron->managed_system_id)
                ->where('source', 'cron')
                ->where('status', '!=', 'resolved')
                ->where('title', "Cron job overdue: {$cron->name}")
                ->exists();

            if (!$exists) {
                $msg = "Scheduled job '{$cron->name}' ({$cron->schedule_expression}) has not pinged since "
                    . ($cron->last_ping_at?->toDateTimeString() ?? 'never') . '.';

                SystemIncident::create([
                    'managed_system_id' => $cron->managed_system_id,
                    'severity' => 'warning',
                    'source' => 'cron',
                    'title' => "Cron job overdue: {$cron->name}",
                    'message' => $msg,
                    'context' => ['cron_monitor_id' => $cron->id, 'slug' => $cron->slug],
                    'status' => 'open',
                ]);

                $this->alerts->dispatch('warning', "Cron Overdue: {$cron->name}", $msg, $cron->system);
            }
        }

        return $overdueCount;
    }

    /**
     * @return array{0: bool|null, 1: Carbon|null}
     */
    protected function inspectSsl(string $url): array
    {
        $parsed = parse_url($url);
        if (($parsed['scheme'] ?? '') !== 'https' || empty($parsed['host'])) {
            return [null, null];
        }

        $host = $parsed['host'];
        $port = $parsed['port'] ?? 443;

        try {
            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $client = @stream_socket_client(
                "ssl://{$host}:{$port}",
                $errno,
                $errstr,
                5,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if (!$client) {
                return [false, null];
            }

            $params = stream_context_get_params($client);
            fclose($client);

            $cert = $params['options']['ssl']['peer_certificate'] ?? null;
            if (!$cert) {
                return [false, null];
            }

            $info = openssl_x509_parse($cert);
            $validTo = isset($info['validTo_time_t']) ? Carbon::createFromTimestamp((int) $info['validTo_time_t']) : null;
            $isValid = $validTo ? $validTo->isFuture() : false;

            return [$isValid, $validTo];
        } catch (\Throwable) {
            return [null, null];
        }
    }
}
