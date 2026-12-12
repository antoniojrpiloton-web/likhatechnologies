@extends('layouts.admin')

@section('title', $system->name . ' Monitoring — Likha Hub')
@section('header', $system->name . ' — Deep-Dive Monitoring')

@section('content')
@php $latest = $system->telemetryRecords->first(); @endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.systems.index') }}" class="text-xs font-medium text-slate-500 hover:text-blue-600">&larr; Back to Systems</a>
    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('admin.systems.live-transactions', $system) }}" class="rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Live Transactions</a>
        <a href="{{ route('admin.systems.sso', $system) }}" target="_blank" class="rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700">Open Admin (SSO) &#8599;</a>
        <a href="{{ $system->base_url }}" target="_blank" class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700">Open App &#8599;</a>
        <form method="POST" action="{{ route('admin.systems.check', $system) }}">
            @csrf
            <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs">Probe Health Now</button>
        </form>
    </div>
</div>

{{-- Telemetry & Health Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-6 gap-4 tabular-nums">
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Status / 30d Uptime</div>
        <div class="font-display text-lg font-bold mt-1 {{ $system->status === 'operational' ? 'text-emerald-600' : ($system->status === 'down' ? 'text-rose-600' : 'text-amber-600') }}">
            {{ ucfirst($system->status) }}
        </div>
        <div class="text-[11px] text-slate-500">{{ number_format($system->uptime_30d, 2) }}% &middot; {{ $system->last_response_ms ?? '—' }}ms</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Server CPU / RAM / Disk</div>
        <div class="text-sm font-bold text-slate-900 mt-1.5">
            {{ $latest?->cpu_load ?? '—' }} / {{ $latest?->memory_used_pct !== null ? $latest->memory_used_pct.'%' : '—' }} / {{ $latest?->disk_used_pct !== null ? $latest->disk_used_pct.'%' : '—' }}
        </div>
        <div class="text-[11px] text-slate-500">PHP {{ $latest?->php_version ?? '—' }} &middot; Laravel {{ $latest?->laravel_version ?? '—' }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Database &amp; Cache</div>
        <div class="text-sm font-bold text-slate-900 mt-1.5">
            {{ $latest?->db_size_mb !== null ? number_format($latest->db_size_mb, 1).' MB' : '—' }} ({{ $latest?->db_connections ?? '—' }} conn)
        </div>
        <div class="text-[11px] text-slate-500">Slow queries: {{ $latest?->db_slow_queries ?? 0 }} &middot; Cache: {{ $latest?->cache_hit_rate !== null ? $latest->cache_hit_rate.'%' : '—' }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Queues &amp; Failed Jobs</div>
        <div class="font-display text-lg font-bold mt-1 {{ ($latest?->failed_jobs ?? 0) > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
            {{ $latest?->failed_jobs ?? 0 }} failed
        </div>
        <div class="text-[11px] text-slate-500">{{ $latest?->queue_pending ?? 0 }} pending</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Tenants / Terminals</div>
        <div class="font-display text-lg font-bold text-slate-900 mt-1">{{ $latest?->active_tenants ?? 0 }} / {{ $latest?->online_terminals ?? 0 }}</div>
        <div class="text-[11px] text-slate-500">{{ $latest?->total_users ?? 0 }} users &middot; {{ $latest?->expiring_soon_count ?? 0 }} expiring</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-[11px] font-semibold text-slate-500">Daily Txns &amp; Revenue</div>
        <div class="font-display text-lg font-bold text-blue-600 mt-1">{{ number_format($latest?->daily_transactions ?? 0) }}</div>
        <div class="text-[11px] text-slate-500">&#8369;{{ number_format($latest?->daily_revenue ?? 0, 2) }}</div>
    </div>
</div>

{{-- Telemetry Integration Key & Endpoints --}}
<section class="rounded-2xl border border-slate-200 bg-white p-5 space-y-4 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-sm font-bold text-slate-900">Telemetry &amp; Crash Reporting Integration</h2>
            <p class="text-xs text-slate-500">Use this <code class="text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded font-semibold">X-Likha-Key</code> header from {{ $system->name }} (web, desktop .exe, or Android .apk) to stream metrics, backups, and crashes.</p>
        </div>
        <form method="POST" action="{{ route('admin.systems.rotate-key', $system) }}" onsubmit="return confirm('Rotate API key? Existing clients using the old key will stop authenticating.')">
            @csrf
            <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 transition">
                Rotate API Key
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 text-xs">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">X-Likha-Key</div>
            <div class="font-mono font-semibold text-emerald-700 bg-white border border-slate-200 rounded-lg px-3 py-2 break-all select-all">{{ $system->telemetry_api_key }}</div>
            <div class="text-[11px] text-slate-600 pt-1 space-y-1">
                <div>Heartbeat: <code class="text-slate-900 font-medium">POST {{ url('/api/v1/telemetry/heartbeat') }}</code></div>
                <div>Error / Crash: <code class="text-slate-900 font-medium">POST {{ url('/api/v1/telemetry/error') }}</code></div>
                <div>Backup Log: <code class="text-slate-900 font-medium">POST {{ url('/api/v1/telemetry/backup') }}</code></div>
                <div>App Update Check: <code class="text-slate-900 font-medium">GET {{ url('/api/v1/systems/' . $system->slug . '/releases/latest') }}</code></div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 overflow-x-auto">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Sample Heartbeat Payload (cURL)</div>
            <pre class="text-[11px] font-mono text-slate-800 leading-relaxed">curl -X POST {{ url('/api/v1/telemetry/heartbeat') }} \
  -H "X-Likha-Key: {{ $system->telemetry_api_key }}" \
  -H "Content-Type: application/json" \
  -d '{"active_tenants":12,"total_users":48,"online_terminals":19,"daily_transactions":320,"daily_revenue":145200,"disk_used_pct":42.5,"memory_used_pct":58.1,"db_size_mb":215.4,"failed_jobs":0}'</pre>
        </div>
    </div>
</section>

{{-- Recent Telemetry History + Settings --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h2 class="font-display text-sm font-bold text-slate-900">Recent Telemetry Heartbeats</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs tabular-nums">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Reported</th>
                        <th class="px-4 py-2.5 font-semibold">CPU / RAM / Disk</th>
                        <th class="px-4 py-2.5 font-semibold">DB / Queue</th>
                        <th class="px-4 py-2.5 font-semibold">Tenants / Txns</th>
                        <th class="px-4 py-2.5 font-semibold">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($system->telemetryRecords as $rec)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-2.5 text-slate-700 whitespace-nowrap">{{ $rec->reported_at->format('M d H:i') }}</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $rec->cpu_load ?? '—' }} / {{ $rec->memory_used_pct ?? '—' }}% / {{ $rec->disk_used_pct ?? '—' }}%</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $rec->db_size_mb ?? '—' }}MB &middot; Q:{{ $rec->queue_pending }} / F:{{ $rec->failed_jobs }}</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $rec->active_tenants }}t &middot; {{ $rec->daily_transactions }} txns</td>
                            <td class="px-4 py-2.5 font-semibold text-emerald-700">&#8369;{{ number_format($rec->daily_revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No telemetry heartbeats received yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Edit System Settings --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">System Configuration</h2>
        <form method="POST" action="{{ route('admin.systems.update', $system) }}" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ $system->name }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Category</label>
                <input type="text" name="category" value="{{ $system->category }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Status Override</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    @foreach(['operational', 'degraded', 'maintenance', 'down'] as $st)
                        <option value="{{ $st }}" @selected($system->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Base URL</label>
                <input type="url" name="base_url" value="{{ $system->base_url }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Health Check URL</label>
                <input type="url" name="health_url" value="{{ $system->health_url }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Live Monitor API URL (optional)</label>
                <input type="url" name="monitor_api_url" value="{{ $system->monitor_api_url }}" placeholder="{{ $system->resolvedMonitorApiUrl() }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">SSO Endpoint URL (optional)</label>
                <input type="url" name="sso_url" value="{{ $system->sso_url }}" placeholder="{{ $system->resolvedSsoUrl() }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ $system->tagline }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">{{ $system->description }}</textarea>
            </div>
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="is_public" value="1" @checked($system->is_public) class="rounded border-slate-300 text-blue-600"> Public
                </label>
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="monitoring_enabled" value="1" @checked($system->monitoring_enabled) class="rounded border-slate-300 text-blue-600"> Auto-Check
                </label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2 text-xs font-semibold text-white shadow-xs">Save Changes</button>
        </form>

        <form method="POST" action="{{ route('admin.systems.destroy', $system) }}" onsubmit="return confirm('Delete this system and all its monitoring history?')" class="pt-3 border-t border-slate-100">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 py-2 text-xs font-semibold text-rose-700">Delete System</button>
        </form>
    </section>
</div>
@endsection
