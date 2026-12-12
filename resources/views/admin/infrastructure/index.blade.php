@extends('layouts.admin')

@section('title', 'Crons, Backups & Alerts — Likha Hub')
@section('header', 'Cron Monitors, Backup Logs & Alert Channels')

@section('content')
{{-- Cron Monitors --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h2 class="font-display text-sm font-bold text-slate-900">Cron / Scheduled Job Heartbeat Monitors</h2>
            <p class="text-xs text-slate-500">Call the ping URL at the end of each cron job. If a job misses its interval + grace window, Likha Hub auto-opens an incident &amp; alerts you.</p>
        </div>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($crons as $cron)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold uppercase
                                {{ $cron->last_status === 'ok' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($cron->last_status === 'pending' ? 'bg-slate-100 text-slate-600 border-slate-200' : 'bg-rose-50 text-rose-700 border-rose-200') }}">
                                {{ $cron->last_status }}
                            </span>
                            <span class="font-semibold text-slate-900">{{ $cron->name }}</span>
                            <span class="text-slate-500">({{ $cron->system->name }})</span>
                            <span class="font-mono text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded">{{ $cron->schedule_expression }}</span>
                        </div>
                        <div class="text-[11px] font-mono text-blue-700 break-all select-all">
                            {{ route('api.cron.ping', $cron->ping_token) }}
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Every {{ $cron->expected_interval_minutes }}m (+{{ $cron->grace_minutes }}m grace)
                            &middot; Last ping: {{ optional($cron->last_ping_at)->diffForHumans() ?? 'Never' }}
                            @if($cron->last_duration_ms !== null)
                                &middot; Duration: {{ $cron->last_duration_ms }}ms
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.crons.destroy', $cron) }}" onsubmit="return confirm('Delete cron monitor?')" class="shrink-0">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-700 font-medium">Delete</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-slate-500">No cron monitors yet.</div>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 h-fit space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">Add Cron Monitor</h2>
        <form method="POST" action="{{ route('admin.crons.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">System *</label>
                <select name="managed_system_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    @foreach($systems as $sys)
                        <option value="{{ $sys->id }}">{{ $sys->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Job Name *</label>
                <input type="text" name="name" required placeholder="e.g. Nightly DB Backup / Subscription Billing" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Cron Expression *</label>
                <input type="text" name="schedule_expression" required value="0 2 * * *" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Interval (mins) *</label>
                    <input type="number" name="expected_interval_minutes" required value="1440" min="1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Grace (mins) *</label>
                    <input type="number" name="grace_minutes" required value="30" min="1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-xs font-semibold text-white shadow-xs">Create Cron Monitor</button>
        </form>
    </section>
</div>

{{-- Alert Notification Channels --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h2 class="font-display text-sm font-bold text-slate-900">Alert Notification Channels (Email / Telegram / Discord / Webhook)</h2>
        </div>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($channels as $ch)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">{{ $ch->typeLabel() }}</span>
                            <span class="font-semibold text-slate-900">{{ $ch->name }}</span>
                            <span class="text-[11px] font-semibold rounded-full border px-2 py-0.5 {{ $ch->is_enabled ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                {{ $ch->is_enabled ? 'Enabled' : 'Disabled' }}
                            </span>
                            <span class="text-[11px] text-slate-500">Min: {{ strtoupper($ch->min_severity) }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Last sent: {{ optional($ch->last_sent_at)->diffForHumans() ?? 'Never' }}
                            @if($ch->last_error)
                                &middot; <span class="text-rose-600 font-medium">Error: {{ $ch->last_error }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.alerts.test', $ch) }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 font-semibold text-blue-700">Send Test</button>
                        </form>
                        <form method="POST" action="{{ route('admin.alerts.toggle', $ch) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-2.5 py-1 font-medium text-slate-700">{{ $ch->is_enabled ? 'Disable' : 'Enable' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.alerts.destroy', $ch) }}" onsubmit="return confirm('Delete alert channel?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-700 font-medium px-1">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-500">No alert channels configured yet.</div>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 h-fit space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">Add Alert Channel</h2>
        <form method="POST" action="{{ route('admin.alerts.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Channel Name *</label>
                <input type="text" name="name" required placeholder="e.g. Ops Telegram / Dev Discord" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Type *</label>
                    <select name="type" id="alert-type" onchange="toggleAlertFields()" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                        <option value="telegram">Telegram Bot</option>
                        <option value="discord">Discord Webhook</option>
                        <option value="email">Email</option>
                        <option value="webhook">Custom Webhook</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Min Severity *</label>
                    <select name="min_severity" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                        <option value="info">Info+</option>
                        <option value="warning" selected>Warning+</option>
                        <option value="critical">Critical Only</option>
                    </select>
                </div>
            </div>

            <div id="field-email" class="hidden">
                <label class="block font-semibold text-slate-700 mb-1">Recipient Email</label>
                <input type="email" name="email" placeholder="ops@likhatechnologies.online" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div id="field-telegram" class="space-y-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Telegram Bot Token</label>
                    <input type="text" name="bot_token" placeholder="123456:ABC-DEF..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Telegram Chat ID</label>
                    <input type="text" name="chat_id" placeholder="-1001234567890" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
                </div>
            </div>
            <div id="field-webhook" class="hidden space-y-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Webhook URL</label>
                    <input type="url" name="webhook_url" placeholder="https://discord.com/api/webhooks/..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div id="field-secret" class="hidden">
                    <label class="block font-semibold text-slate-700 mb-1">Signing Secret (optional)</label>
                    <input type="text" name="secret" placeholder="HMAC SHA-256 secret" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-xs font-semibold text-white shadow-xs">Save Alert Channel</button>
        </form>
    </section>
</div>

{{-- Backup History --}}
<section id="backups" class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
    <div class="px-5 py-4 border-b border-slate-200/80">
        <h2 class="font-display text-sm font-bold text-slate-900">Database &amp; File Backup History</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs tabular-nums">
            <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">System</th>
                    <th class="px-4 py-3 font-semibold">Type / Disk</th>
                    <th class="px-4 py-3 font-semibold">File</th>
                    <th class="px-4 py-3 font-semibold">Size / Duration</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Ran At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($backups as $b)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $b->system->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ ucfirst($b->backup_type) }} &middot; {{ $b->storage_disk }}</td>
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $b->file_name ?: '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ number_format($b->size_mb, 2) }} MB &middot; {{ $b->duration_seconds }}s</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold uppercase {{ $b->status === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">{{ $b->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $b->ran_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No backup runs reported yet. Send backups to <code class="text-slate-800 font-medium">POST /api/v1/telemetry/backup</code>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<script>
function toggleAlertFields() {
    const type = document.getElementById('alert-type').value;
    document.getElementById('field-email').classList.toggle('hidden', type !== 'email');
    document.getElementById('field-telegram').classList.toggle('hidden', type !== 'telegram');
    document.getElementById('field-webhook').classList.toggle('hidden', type !== 'discord' && type !== 'webhook');
    document.getElementById('field-secret').classList.toggle('hidden', type !== 'webhook');
}
toggleAlertFields();
</script>
@endsection
