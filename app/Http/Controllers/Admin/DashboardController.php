<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlertChannel;
use App\Models\BackupLog;
use App\Models\CronMonitor;
use App\Models\DownloadLog;
use App\Models\ErrorLog;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use App\Models\SystemIncident;
use App\Services\HealthCheckService;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index()
    {
        $systems = ManagedSystem::with([
            'latestTelemetry',
            'latestBackup',
            'openIncidents',
            'openErrorLogs',
            'releases' => fn ($q) => $q->where('is_latest', true),
        ])->orderBy('sort_order')->orderBy('name')->get();

        // Rollup SaaS / Business + Infrastructure KPIs from latest telemetry of each system
        $totals = [
            'systems_total' => $systems->count(),
            'systems_online' => $systems->where('status', 'operational')->count(),
            'systems_down' => $systems->where('status', 'down')->count(),
            'avg_uptime' => $systems->count() > 0 ? round((float) $systems->avg('uptime_30d'), 2) : 100.00,
            'avg_latency' => $systems->whereNotNull('last_response_ms')->count() > 0
                ? (int) round((float) $systems->whereNotNull('last_response_ms')->avg('last_response_ms'))
                : 0,
            'active_tenants' => 0,
            'total_users' => 0,
            'online_terminals' => 0,
            'daily_transactions' => 0,
            'daily_revenue' => 0.0,
            'active_subscriptions' => 0,
            'expiring_soon' => 0,
            'queue_pending' => 0,
            'failed_jobs' => 0,
            'open_incidents' => SystemIncident::where('status', '!=', 'resolved')->count(),
            'open_errors' => ErrorLog::where('status', '!=', 'resolved')->count(),
            'total_downloads' => (int) SoftwareRelease::sum('download_count'),
            'downloads_7d' => DownloadLog::where('downloaded_at', '>=', now()->subDays(7))->count(),
            'crons_total' => CronMonitor::where('is_enabled', true)->count(),
            'crons_unhealthy' => CronMonitor::where('is_enabled', true)->whereIn('last_status', ['late', 'failed'])->count(),
            'alert_channels_enabled' => AlertChannel::where('is_enabled', true)->count(),
        ];

        $appVersionMap = [];
        foreach ($systems as $sys) {
            $t = $sys->latestTelemetry;
            if (!$t) {
                continue;
            }
            $totals['active_tenants'] += $t->active_tenants;
            $totals['total_users'] += $t->total_users;
            $totals['online_terminals'] += $t->online_terminals;
            $totals['daily_transactions'] += $t->daily_transactions;
            $totals['daily_revenue'] += $t->daily_revenue;
            $totals['active_subscriptions'] += $t->active_subscriptions;
            $totals['expiring_soon'] += $t->expiring_soon_count;
            $totals['queue_pending'] += $t->queue_pending;
            $totals['failed_jobs'] += $t->failed_jobs;

            if (is_array($t->active_app_versions)) {
                foreach ($t->active_app_versions as $platform => $versions) {
                    if (!is_array($versions)) {
                        continue;
                    }
                    foreach ($versions as $ver => $count) {
                        $key = "{$sys->name} · {$platform} v{$ver}";
                        $appVersionMap[$key] = ($appVersionMap[$key] ?? 0) + (int) $count;
                    }
                }
            }
        }
        arsort($appVersionMap);

        $openIncidents = SystemIncident::with('system')
            ->where('status', '!=', 'resolved')
            ->latest()
            ->limit(8)
            ->get();

        $recentErrors = ErrorLog::with('system')
            ->where('status', '!=', 'resolved')
            ->latest('last_seen_at')
            ->limit(8)
            ->get();

        $recentBackups = BackupLog::with('system')
            ->latest('ran_at')
            ->limit(6)
            ->get();

        $crons = CronMonitor::with('system')
            ->orderByRaw("CASE WHEN last_status IN ('failed','late') THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->limit(8)
            ->get();

        $topReleases = SoftwareRelease::with('system')
            ->where('is_latest', true)
            ->orderByDesc('download_count')
            ->limit(6)
            ->get();

        // Chart 1: Recent HTTP Response Latency (last 20 checks)
        $recentChecks = \App\Models\HealthCheck::with('system')
            ->latest('checked_at')
            ->limit(20)
            ->get()
            ->reverse()
            ->values();

        // Chart 2: Downloads over last 7 days
        $downloads7dLabels = [];
        $downloads7dValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $downloads7dLabels[] = $day->format('M d');
            $downloads7dValues[] = DownloadLog::whereDate('downloaded_at', $day->toDateString())->count();
        }

        // Chart 3: Downloads by platform
        $platformTotals = [
            'Windows (.exe)' => (int) SoftwareRelease::where('platform', 'windows_exe')->sum('download_count'),
            'Android (.apk)' => (int) SoftwareRelease::where('platform', 'android_apk')->sum('download_count'),
            'Play (.aab)' => (int) SoftwareRelease::where('platform', 'android_aab')->sum('download_count'),
            'macOS / Linux' => (int) SoftwareRelease::whereIn('platform', ['macos', 'linux'])->sum('download_count'),
        ];

        $charts = [
            'latencyLabels' => $recentChecks->map(fn ($c) => $c->checked_at->format('H:i'))->values(),
            'latencyValues' => $recentChecks->map(fn ($c) => (int) $c->response_time_ms)->values(),
            'latencySystems' => $recentChecks->map(fn ($c) => $c->system?->name ?? 'System')->values(),
            'downloads7dLabels' => $downloads7dLabels,
            'downloads7dValues' => $downloads7dValues,
            'platformLabels' => array_keys($platformTotals),
            'platformValues' => array_values($platformTotals),
        ];

        return view('admin.dashboard', compact(
            'systems',
            'totals',
            'appVersionMap',
            'openIncidents',
            'recentErrors',
            'recentBackups',
            'crons',
            'topReleases',
            'charts'
        ));
    }

    public function checkAll(\Illuminate\Http\Request $request, HealthCheckService $service)
    {
        $checked = $service->checkAll();
        $overdue = $service->checkStaleCrons();
        $msg = "Health check complete: {$checked} system(s) probed, {$overdue} overdue cron(s) flagged.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }
}
