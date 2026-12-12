<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlertChannel;
use App\Models\BackupLog;
use App\Models\CronMonitor;
use App\Models\ManagedSystem;
use App\Services\AlertDispatcherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InfrastructureController extends Controller
{
    public function index()
    {
        $systems = ManagedSystem::orderBy('name')->get();
        $crons = CronMonitor::with('system')->orderBy('managed_system_id')->orderBy('name')->get();
        $backups = BackupLog::with('system')->latest('ran_at')->limit(30)->get();
        $channels = AlertChannel::orderBy('name')->get();

        return view('admin.infrastructure.index', compact('systems', 'crons', 'backups', 'channels'));
    }

    public function storeCron(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'managed_system_id' => ['required', 'exists:managed_systems,id'],
            'name' => ['required', 'string', 'max:120'],
            'schedule_expression' => ['required', 'string', 'max:64'],
            'expected_interval_minutes' => ['required', 'integer', 'min:1', 'max:43200'],
            'grace_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        $cron = CronMonitor::create($data);

        return back()->with('status', "Cron monitor '{$cron->name}' created. Ping URL is ready.");
    }

    public function destroyCron(Request $request, CronMonitor $cron)
    {
        $name = $cron->name;
        $cron->delete();
        $msg = "Deleted cron monitor '{$name}'.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function storeAlert(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:email,telegram,discord,webhook'],
            'min_severity' => ['required', 'in:info,warning,critical'],
            'email' => ['nullable', 'email'],
            'bot_token' => ['nullable', 'string', 'max:200'],
            'chat_id' => ['nullable', 'string', 'max:100'],
            'webhook_url' => ['nullable', 'url', 'max:500'],
            'secret' => ['nullable', 'string', 'max:120'],
        ]);

        $config = match ($data['type']) {
            'email' => ['email' => $data['email'] ?? ''],
            'telegram' => ['bot_token' => $data['bot_token'] ?? '', 'chat_id' => $data['chat_id'] ?? ''],
            'discord' => ['webhook_url' => $data['webhook_url'] ?? ''],
            'webhook' => ['webhook_url' => $data['webhook_url'] ?? '', 'secret' => $data['secret'] ?? ''],
        };

        AlertChannel::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'min_severity' => $data['min_severity'],
            'config' => $config,
            'is_enabled' => true,
        ]);

        $msg = "Alert channel '{$data['name']}' added.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function toggleAlert(Request $request, AlertChannel $channel)
    {
        $channel->update(['is_enabled' => !$channel->is_enabled]);
        $msg = "Alert channel '{$channel->name}' " . ($channel->is_enabled ? 'enabled' : 'disabled') . '.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function testAlert(Request $request, AlertChannel $channel, AlertDispatcherService $alerts)
    {
        $result = $alerts->sendTest($channel);

        if ($result['ok']) {
            $msg = "Test alert sent successfully to '{$channel->name}'.";
            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
            }
            return back()->with('status', $msg);
        }

        $err = "Test alert failed for '{$channel->name}': " . ($result['error'] ?? 'Unknown error');
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $err], 422);
        }
        return back()->with('error', $err);
    }

    public function destroyAlert(Request $request, AlertChannel $channel)
    {
        $name = $channel->name;
        $channel->delete();
        $msg = "Deleted alert channel '{$name}'.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }
}
