<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use App\Models\SystemIncident;
use App\Services\HealthCheckService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommandCenterController extends Controller
{
    public function dashboard(): View
    {
        $systems = ManagedSystem::with(['latestTelemetry', 'openIncidents'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $openIncidents = SystemIncident::with('system')
            ->where('status', '!=', 'resolved')
            ->latest()
            ->limit(10)
            ->get();

        $recentReleases = SoftwareRelease::with('system')
            ->latest('published_at')
            ->limit(6)
            ->get();

        $summary = [
            'total_systems' => $systems->count(),
            'systems_up' => $systems->where('status', 'operational')->count(),
            'systems_down' => $systems->whereIn('status', ['down', 'degraded'])->count(),
            'avg_latency' => (int) round($systems->whereNotNull('last_response_ms')->avg('last_response_ms') ?? 0),
            'total_tenants' => $systems->sum(fn ($s) => (int) ($s->latestTelemetry->active_tenants ?? 0)),
            'online_terminals' => $systems->sum(fn ($s) => (int) ($s->latestTelemetry->online_terminals ?? 0)),
            'daily_transactions' => $systems->sum(fn ($s) => (int) ($s->latestTelemetry->daily_transactions ?? 0)),
            'daily_revenue' => $systems->sum(fn ($s) => (float) ($s->latestTelemetry->daily_revenue ?? 0)),
            'open_incidents' => $openIncidents->count(),
            'total_downloads' => (int) SoftwareRelease::sum('download_count'),
        ];

        return view('admin.dashboard', compact('systems', 'openIncidents', 'recentReleases', 'summary'));
    }

    public function runAllChecks(HealthCheckService $service): RedirectResponse
    {
        $count = $service->checkAll();
        return back()->with('success', "Completed live uptime & SSL checks for {$count} system(s).");
    }

    public function systems(): View
    {
        $systems = ManagedSystem::with(['latestTelemetry', 'healthChecks' => fn ($q) => $q->latest('checked_at')->limit(12)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.systems', compact('systems'));
    }

    public function storeSystem(Request $request, HealthCheckService $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1500'],
            'base_url' => ['required', 'url', 'max:255'],
            'health_url' => ['required', 'url', 'max:255'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $system = ManagedSystem::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(4)),
            'category' => $data['category'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'base_url' => rtrim($data['base_url'], '/'),
            'health_url' => $data['health_url'],
            'accent_color' => $data['accent_color'] ?: '#1D4ED8',
            'is_public' => $request->boolean('is_public', true),
        ]);

        $service->checkSystem($system);

        return back()->with('success', "{$system->name} added and checked successfully.");
    }

    public function checkSingleSystem(ManagedSystem $system, HealthCheckService $service): RedirectResponse
    {
        $check = $service->checkSystem($system);
        $msg = $check->is_up
            ? "{$system->name} is UP ({$check->status_code}, {$check->response_time_ms}ms)."
            : "{$system->name} check FAILED: {$check->error_message}";

        return back()->with($check->is_up ? 'success' : 'error', $msg);
    }

    public function deleteSystem(ManagedSystem $system): RedirectResponse
    {
        $name = $system->name;
        $system->delete();
        return back()->with('success', "{$name} removed from monitoring.");
    }

    public function releases(): View
    {
        $systems = ManagedSystem::orderBy('name')->get();
        $releases = SoftwareRelease::with('system')
            ->latest('published_at')
            ->get();

        return view('admin.releases', compact('systems', 'releases'));
    }

    public function storeRelease(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'managed_system_id' => ['required', 'exists:managed_systems,id'],
            'platform' => ['required', 'in:windows_exe,android_apk,android_aab,macos,linux'],
            'version' => ['required', 'string', 'max:40'],
            'build_number' => ['nullable', 'integer', 'min:1'],
            'release_notes' => ['nullable', 'string', 'max:4000'],
            'is_latest' => ['nullable', 'boolean'],
            'is_mandatory' => ['nullable', 'boolean'],
            'is_public' => ['nullable', 'boolean'],
            'installer_file' => ['required', 'file', 'max:512000'], // up to 500MB
        ]);

        $file = $request->file('installer_file');
        $originalName = $file->getClientOriginalName();
        $storedPath = $file->storeAs('releases/' . $data['platform'], time() . '_' . $originalName, 'public');
        $fullPath = Storage::disk('public')->path($storedPath);

        if ($request->boolean('is_latest', true)) {
            SoftwareRelease::where('managed_system_id', $data['managed_system_id'])
                ->where('platform', $data['platform'])
                ->update(['is_latest' => false]);
        }

        SoftwareRelease::create([
            'managed_system_id' => $data['managed_system_id'],
            'platform' => $data['platform'],
            'version' => $data['version'],
            'build_number' => (int) ($data['build_number'] ?? 1),
            'file_name' => $originalName,
            'file_path' => $storedPath,
            'file_size_bytes' => $file->getSize(),
            'sha256_checksum' => is_file($fullPath) ? hash_file('sha256', $fullPath) : null,
            'release_notes' => $data['release_notes'] ?? null,
            'is_latest' => $request->boolean('is_latest', true),
            'is_mandatory' => $request->boolean('is_mandatory', false),
            'is_public' => $request->boolean('is_public', true),
            'published_at' => now(),
        ]);

        return back()->with('success', "Release v{$data['version']} ({$originalName}) published!");
    }

    public function deleteRelease(SoftwareRelease $release): RedirectResponse
    {
        if ($release->file_path && Storage::disk('public')->exists($release->file_path)) {
            Storage::disk('public')->delete($release->file_path);
        }
        $release->delete();
        return back()->with('success', 'Release deleted.');
    }

    public function incidents(): View
    {
        $systems = ManagedSystem::orderBy('name')->get();
        $incidents = SystemIncident::with('system')->latest()->limit(100)->get();

        return view('admin.incidents', compact('systems', 'incidents'));
    }

    public function storeIncident(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'managed_system_id' => ['required', 'exists:managed_systems,id'],
            'severity' => ['required', 'in:info,warning,critical'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        SystemIncident::create([
            'managed_system_id' => $data['managed_system_id'],
            'severity' => $data['severity'],
            'source' => 'manual',
            'title' => $data['title'],
            'message' => $data['message'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('success', 'Incident logged.');
    }

    public function resolveIncident(SystemIncident $incident): RedirectResponse
    {
        $incident->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Incident marked as resolved.');
    }

    public function integration(): View
    {
        $systems = ManagedSystem::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.integration', compact('systems'));
    }
}
