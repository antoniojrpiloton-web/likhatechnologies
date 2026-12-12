<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErrorLog;
use App\Models\ManagedSystem;
use App\Models\SystemIncident;
use App\Services\AlertDispatcherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $systems = ManagedSystem::orderBy('name')->get();

        $incidentsQuery = SystemIncident::with('system')->latest();
        if ($request->filled('system_id')) {
            $incidentsQuery->where('managed_system_id', $request->integer('system_id'));
        }
        if ($request->filled('incident_status')) {
            $incidentsQuery->where('status', $request->string('incident_status')->toString());
        }
        $incidents = $incidentsQuery->limit(50)->get();

        $errorsQuery = ErrorLog::with('system')->latest('last_seen_at');
        if ($request->filled('system_id')) {
            $errorsQuery->where('managed_system_id', $request->integer('system_id'));
        }
        if ($request->filled('platform')) {
            $errorsQuery->where('platform', $request->string('platform')->toString());
        }
        $errorLogs = $errorsQuery->limit(50)->get();

        return view('admin.incidents.index', compact('systems', 'incidents', 'errorLogs'));
    }

    public function store(Request $request, AlertDispatcherService $alerts): RedirectResponse
    {
        $data = $request->validate([
            'managed_system_id' => ['required', 'exists:managed_systems,id'],
            'severity' => ['required', 'in:info,warning,critical'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]);

        $incident = SystemIncident::create([
            'managed_system_id' => $data['managed_system_id'],
            'severity' => $data['severity'],
            'source' => 'manual',
            'title' => $data['title'],
            'message' => $data['message'] ?? null,
            'status' => 'open',
        ]);

        if ($request->boolean('notify_channels', true)) {
            $alerts->dispatch($incident->severity, $incident->title, $incident->message ?? '', $incident->system);
        }

        return back()->with('status', 'Incident logged.');
    }

    public function updateStatus(Request $request, SystemIncident $incident)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,investigating,resolved'],
        ]);

        $incident->update([
            'status' => $data['status'],
            'resolved_at' => $data['status'] === 'resolved' ? now() : null,
        ]);

        $msg = "Incident marked as {$data['status']}.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function updateErrorStatus(Request $request, ErrorLog $errorLog)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,acknowledged,resolved'],
        ]);

        $errorLog->update([
            'status' => $data['status'],
            'resolved_at' => $data['status'] === 'resolved' ? now() : null,
        ]);

        $msg = "Error log marked as {$data['status']}.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }
}
