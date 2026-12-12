<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManagedSystem;
use App\Services\HealthCheckService;
use App\Services\SubsystemBridgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SystemController extends Controller
{
    public function index()
    {
        $systems = ManagedSystem::with(['latestTelemetry', 'openIncidents', 'releases'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.systems.index', compact('systems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:managed_systems,slug'],
            'category' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'base_url' => ['required', 'url', 'max:255'],
            'health_url' => ['required', 'url', 'max:255'],
            'monitor_api_url' => ['nullable', 'url', 'max:255'],
            'sso_url' => ['nullable', 'url', 'max:255'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_public' => ['nullable', 'boolean'],
            'monitoring_enabled' => ['nullable', 'boolean'],
        ]);

        $baseSlug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $slug = $baseSlug ?: 'system';
        $suffix = 2;
        while (ManagedSystem::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $data['slug'] = $slug;
        $data['is_public'] = $request->boolean('is_public', true);
        $data['monitoring_enabled'] = $request->boolean('monitoring_enabled', true);
        $data['accent_color'] = !empty($data['accent_color']) ? $data['accent_color'] : '#1D4ED8';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $system = ManagedSystem::create($data);
        $msg = "System '{$system->name}' added with API key generated.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $msg,
                'redirect' => route('admin.systems.show', $system),
            ], 201);
        }

        return redirect()->route('admin.systems.show', $system)->with('status', $msg);
    }

    public function show(ManagedSystem $system)
    {
        $system->load([
            'healthChecks' => fn ($q) => $q->limit(48),
            'telemetryRecords' => fn ($q) => $q->limit(24),
            'incidents' => fn ($q) => $q->limit(20),
            'errorLogs' => fn ($q) => $q->limit(20),
            'cronMonitors',
            'backupLogs' => fn ($q) => $q->limit(15),
            'releases',
        ]);

        return view('admin.systems.show', compact('system'));
    }

    public function update(Request $request, ManagedSystem $system)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'base_url' => ['required', 'url', 'max:255'],
            'health_url' => ['required', 'url', 'max:255'],
            'monitor_api_url' => ['nullable', 'url', 'max:255'],
            'sso_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:operational,degraded,down,maintenance'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_public'] = $request->boolean('is_public');
        $data['monitoring_enabled'] = $request->boolean('monitoring_enabled');

        $system->update($data);
        $msg = "System '{$system->name}' updated.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function destroy(ManagedSystem $system): RedirectResponse
    {
        $name = $system->name;
        $system->delete();

        return redirect()->route('admin.systems.index')
            ->with('status', "System '{$name}' deleted.");
    }

    public function checkNow(Request $request, ManagedSystem $system, HealthCheckService $service)
    {
        $check = $service->checkSystem($system);
        $msg = "{$system->name} checked: " . ($check->is_up ? "UP (HTTP {$check->status_code}, {$check->response_time_ms}ms)" : "DOWN ({$check->error_message})");

        if ($request->expectsJson()) {
            return response()->json(['ok' => $check->is_up, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function rotateKey(Request $request, ManagedSystem $system)
    {
        $system->update(['telemetry_api_key' => 'lk_' . Str::random(44)]);
        $msg = 'Telemetry API key rotated. Update X-Likha-Key on the client system.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function ssoJump(Request $request, ManagedSystem $system, SubsystemBridgeService $bridge): RedirectResponse
    {
        $url = $bridge->buildSsoRedirectUrl($system, $request->user());

        return redirect()->away($url);
    }

    public function liveTransactions(Request $request, ManagedSystem $system, SubsystemBridgeService $bridge)
    {
        $filters = [
            'limit' => min(100, max(10, (int) $request->query('limit', 40))),
            'search' => trim((string) $request->query('search', '')),
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
            'tenant_id' => $request->query('tenant_id'),
        ];

        $feed = $bridge->fetchLiveTransactions($system, $filters);

        if ($request->expectsJson()) {
            return response()->json($feed);
        }

        return view('admin.systems.transactions', compact('system', 'feed', 'filters'));
    }
}
