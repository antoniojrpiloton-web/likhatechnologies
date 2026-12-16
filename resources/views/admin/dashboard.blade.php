@extends('layouts.admin')

@section('title', 'Command Center — AnMari Technologies')
@section('header', 'Likha Hub Command Center')

@section('content')
{{-- Signature Royal-Blue Gradient Hero Card (AnMari POS Aesthetic) --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] p-6 sm:p-8 text-white shadow-xl shadow-blue-600/20">
    {{-- Layered organic translucent circles --}}
    <div class="pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-white/10"></div>
    <div class="pointer-events-none absolute -bottom-24 right-24 h-64 w-64 rounded-full bg-sky-300/15"></div>
    <div class="pointer-events-none absolute top-10 left-1/3 h-44 w-44 rounded-full bg-indigo-900/20"></div>

    <div class="relative z-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-blue-100/90">
                    AnMari Technologies &middot; Overall Systems Health
                </div>
                <div class="mt-1.5 flex items-baseline gap-2.5 tabular-nums">
                    @php
                        $uptimeStr = number_format($totals['avg_uptime'], 2);
                        [$upWhole, $upDec] = explode('.', $uptimeStr);
                    @endphp
                    <span class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight">
                        {{ $upWhole }}<span class="text-xl sm:text-2xl font-bold text-blue-200">.{{ $upDec }}%</span>
                    </span>
                    <span class="text-sm sm:text-base font-semibold text-blue-100/90">Global 30-Day SLA</span>
                </div>
                <p class="text-xs text-blue-100/85 mt-1.5">
                    {{ $totals['systems_online'] }} of {{ $totals['systems_total'] }} systems operational &middot; {{ number_format($totals['total_users']) }} total users &middot; {{ number_format($totals['total_downloads']) }} .exe/.apk downloads
                </p>
            </div>

            {{-- Frosted Status Pill --}}
            <div class="flex items-center gap-2 shrink-0">
                @if($totals['systems_down'] > 0)
                    <span class="inline-flex items-center gap-2 rounded-full bg-rose-500/30 border border-rose-200/40 backdrop-blur-md px-4 py-1.5 text-xs font-semibold text-white">
                        <span class="h-2 w-2 rounded-full bg-rose-300 animate-pulse"></span>
                        {{ $totals['systems_down'] }} System(s) Down
                    </span>
                @elseif($totals['open_incidents'] > 0)
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/25 border border-amber-200/40 backdrop-blur-md px-4 py-1.5 text-xs font-semibold text-white">
                        <span class="h-2 w-2 rounded-full bg-amber-300 animate-pulse"></span>
                        {{ $totals['open_incidents'] }} Open Incident(s)
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 backdrop-blur-md px-4 py-1.5 text-xs font-semibold text-white">
                        <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        All Systems Healthy
                    </span>
                @endif
            </div>
        </div>

        {{-- Frosted Glass Inner Stats Strip --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 rounded-2xl bg-white/12 border border-white/20 backdrop-blur-md tabular-nums">
            <div class="px-4 py-3.5 text-center">
                <div class="text-[11px] font-medium text-blue-100/85">Systems Online</div>
                <div class="font-display text-lg sm:text-xl font-bold text-white mt-0.5">{{ $totals['systems_online'] }} / {{ $totals['systems_total'] }}</div>
            </div>
            <div class="px-4 py-3.5 text-center">
                <div class="text-[11px] font-medium text-blue-100/85">Avg Latency</div>
                <div class="font-display text-lg sm:text-xl font-bold text-white mt-0.5">{{ $totals['avg_latency'] }} ms</div>
            </div>
            <div class="px-4 py-3.5 text-center">
                <div class="text-[11px] font-medium text-blue-100/85">App Downloads</div>
                <div class="font-display text-lg sm:text-xl font-bold text-white mt-0.5">{{ number_format($totals['total_downloads']) }}</div>
            </div>
            <div class="px-4 py-3.5 text-center">
                <div class="text-[11px] font-medium text-blue-100/85">Alerts &amp; Crashes</div>
                <div class="font-display text-lg sm:text-xl font-bold mt-0.5 {{ ($totals['open_incidents'] + $totals['open_errors']) > 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                    {{ $totals['open_incidents'] + $totals['open_errors'] }}
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Pastel-Squircle Quick Action Cards (Signature 4-tile grid) --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <a href="{{ route('admin.systems.index') }}" class="group rounded-2xl bg-white border border-slate-200/80 p-4 flex items-center gap-4 shadow-[0_2px_10px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-blue-200 transition">
        <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
        </div>
        <div class="min-w-0">
            <div class="font-display text-sm font-bold text-slate-900 group-hover:text-blue-600 transition">Company Systems</div>
            <div class="text-xs text-slate-500 truncate">Add apps &amp; API keys ({{ $totals['systems_total'] }})</div>
        </div>
    </a>

    <a href="{{ route('admin.releases.index') }}" class="group rounded-2xl bg-white border border-slate-200/80 p-4 flex items-center gap-4 shadow-[0_2px_10px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-emerald-200 transition">
        <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        </div>
        <div class="min-w-0">
            <div class="font-display text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition">Releases (.EXE / .APK)</div>
            <div class="text-xs text-slate-500 truncate">Upload or link installers</div>
        </div>
    </a>

    <a href="{{ route('admin.infrastructure.index') }}" class="group rounded-2xl bg-white border border-slate-200/80 p-4 flex items-center gap-4 shadow-[0_2px_10px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-amber-200 transition">
        <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="min-w-0">
            <div class="font-display text-sm font-bold text-slate-900 group-hover:text-amber-700 transition">Crons &amp; Backups</div>
            <div class="text-xs text-slate-500 truncate">{{ $totals['crons_total'] }} crons &middot; {{ $totals['alert_channels_enabled'] }} alert channels</div>
        </div>
    </a>

    <a href="{{ route('admin.incidents.index') }}" class="group rounded-2xl bg-white border border-slate-200/80 p-4 flex items-center gap-4 shadow-[0_2px_10px_rgba(15,23,42,0.03)] hover:shadow-md hover:border-rose-200 transition">
        <div class="h-12 w-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div class="min-w-0">
            <div class="font-display text-sm font-bold text-slate-900 group-hover:text-rose-700 transition">Incidents &amp; Crashes</div>
            <div class="text-xs text-slate-500 truncate">{{ $totals['open_incidents'] }} open &middot; {{ $totals['open_errors'] }} crash logs</div>
        </div>
    </a>
</section>

{{-- Interactive Charts Row --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="xl:col-span-2 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="font-display text-base font-bold text-slate-900">Response Latency Trend (ms)</h2>
                <p class="text-xs text-slate-500">Live probe response speeds across all company systems.</p>
            </div>
            <span class="rounded-full bg-blue-50 text-blue-700 px-3 py-1 text-[11px] font-semibold">Avg {{ $totals['avg_latency'] }}ms</span>
        </div>
        <div class="h-56 relative">
            <canvas id="latencyChart"></canvas>
            @if($charts['latencyValues']->isEmpty())
                <div class="absolute inset-0 flex flex-col items-center justify-center bg-slate-50/90 rounded-2xl border border-dashed border-slate-200 text-center p-4">
                    <div class="text-xs font-semibold text-slate-700">No health probe history yet</div>
                    <p class="text-[11px] text-slate-500 mt-1">Click <strong>Run All Health Checks</strong> above to capture live latency.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_2px_12px_rgba(15,23,42,0.03)] flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="font-display text-base font-bold text-slate-900">7-Day Downloads</h2>
                <p class="text-xs text-slate-500">.EXE &amp; .APK install activity.</p>
            </div>
            <span class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-[11px] font-semibold">+{{ number_format($totals['downloads_7d']) }}</span>
        </div>
        <div class="h-56 relative">
            <canvas id="downloadsChart"></canvas>
        </div>
    </section>
</div>

{{-- Live Systems Monitoring Section (Search + Filter Pills + Matrix) --}}
<section class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-display text-lg font-bold text-slate-900">Monitored Systems</h2>
        <a href="{{ route('admin.systems.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Manage All Systems &rarr;</a>
    </div>

    {{-- Pill Search & Filter Chips --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="relative flex-1 max-w-md">
            <svg class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" id="system-search" oninput="filterSystemsTable()" placeholder="Search system, category, or status..."
                   class="w-full rounded-2xl border border-slate-200/90 bg-white pl-10 pr-4 py-2.5 text-xs text-slate-800 shadow-[0_2px_8px_rgba(15,23,42,0.03)] focus:border-blue-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2 flex-wrap" id="status-filter-pills">
            <button type="button" onclick="setStatusFilter('all', this)" class="filter-pill rounded-full px-4 py-1.5 text-xs font-semibold bg-blue-600 text-white shadow-xs transition">All Systems</button>
            <button type="button" onclick="setStatusFilter('operational', this)" class="filter-pill rounded-full px-4 py-1.5 text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition">Operational</button>
            <button type="button" onclick="setStatusFilter('issue', this)" class="filter-pill rounded-full px-4 py-1.5 text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition">Degraded / Down</button>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">System</th>
                        <th class="px-4 py-3.5 font-semibold">Status &amp; SLA</th>
                        <th class="px-4 py-3.5 font-semibold">SSL</th>
                        <th class="px-4 py-3.5 font-semibold min-w-[200px]">Server (RAM / Disk)</th>
                        <th class="px-4 py-3.5 font-semibold">DB &amp; Queues</th>
                        <th class="px-4 py-3.5 font-semibold">SaaS Metrics</th>
                        <th class="px-4 py-3.5 font-semibold">Backup</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="systems-matrix-body" class="divide-y divide-slate-100 tabular-nums">
                    @forelse($systems as $sys)
                        @php
                            $t = $sys->latestTelemetry;
                            $sslDays = $sys->sslDaysRemaining();
                            $badge = match($sys->status) {
                                'operational' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
                                'degraded' => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500'],
                                'maintenance' => ['bg-sky-50 text-sky-700 border-sky-200', 'bg-sky-500'],
                                default => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500'],
                            };
                            $ramPct = $t?->memory_used_pct;
                            $diskPct = $t?->disk_used_pct;
                        @endphp
                        <tr class="system-row hover:bg-blue-50/30 transition"
                            data-status="{{ $sys->status }}"
                            data-search="{{ strtolower($sys->name . ' ' . $sys->category . ' ' . $sys->status) }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-xl flex items-center justify-center font-display font-bold text-xs text-white shrink-0 shadow-xs" style="background-color: {{ $sys->accent_color ?: '#2563EB' }}">
                                        {{ strtoupper(substr($sys->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.systems.show', $sys) }}" class="font-display font-bold text-slate-900 hover:text-blue-600">{{ $sys->name }}</a>
                                        <div class="text-[11px] text-slate-500">{{ $sys->category }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badge[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>
                                    {{ ucfirst($sys->status) }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    {{ number_format($sys->uptime_30d, 2) }}% &middot; <span class="font-mono">{{ $sys->last_response_ms ? $sys->last_response_ms . 'ms' : '—' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($sslDays !== null)
                                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $sslDays <= 14 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $sslDays }}d left
                                    </span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($t)
                                    <div class="space-y-1.5 text-[11px]">
                                        <div>
                                            <div class="flex justify-between text-slate-600 mb-0.5">
                                                <span>RAM <span class="text-slate-400">(CPU {{ $t->cpu_load ?? '—' }})</span></span>
                                                <span class="font-mono font-semibold text-slate-800">{{ $ramPct !== null ? $ramPct.'%' : '—' }}</span>
                                            </div>
                                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ ($ramPct ?? 0) >= 85 ? 'bg-rose-500' : (($ramPct ?? 0) >= 70 ? 'bg-amber-500' : 'bg-blue-600') }}" style="width: {{ min(100, max(0, (float) ($ramPct ?? 0))) }}%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between text-slate-600 mb-0.5">
                                                <span>Disk</span>
                                                <span class="font-mono font-semibold text-slate-800">{{ $diskPct !== null ? $diskPct.'%' : '—' }}</span>
                                            </div>
                                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ ($diskPct ?? 0) >= 85 ? 'bg-rose-500' : (($diskPct ?? 0) >= 70 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ min(100, max(0, (float) ($diskPct ?? 0))) }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400">Awaiting heartbeat</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($t)
                                    <div class="text-[11px] text-slate-600 space-y-0.5">
                                        <div>DB: <strong class="text-slate-900">{{ $t->db_size_mb !== null ? number_format($t->db_size_mb, 1) . ' MB' : '—' }}</strong></div>
                                        <div>Queue: <strong class="text-slate-900">{{ $t->queue_pending }}</strong> &middot; Failed: <strong class="{{ $t->failed_jobs > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $t->failed_jobs }}</strong></div>
                                    </div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($t)
                                    <div class="text-[11px] text-slate-600 space-y-0.5">
                                        <div><strong class="text-slate-900">{{ $t->active_tenants }}</strong> tenants &middot; <strong class="text-slate-900">{{ $t->online_terminals }}</strong> pos</div>
                                        <div class="text-slate-500">{{ number_format($t->daily_transactions) }} txns &middot; {{ $t->expiring_soon_count }} exp</div>
                                    </div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @php $b = $sys->latestBackup; @endphp
                                @if($b)
                                    <span class="inline-block rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase {{ $b->status === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">{{ $b->status }}</span>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $b->ran_at->diffForHumans() }}</div>
                                @elseif($t && $t->last_backup_status)
                                    <span class="inline-block rounded-full border px-2 py-0.5 text-[10px] font-semibold uppercase {{ $t->last_backup_status === 'ok' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">{{ $t->last_backup_status }}</span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.systems.live-transactions', $sys) }}" class="rounded-full bg-emerald-50 hover:bg-emerald-100 px-3 py-1 text-[11px] font-semibold text-emerald-700 transition">Live Txns</a>
                                <a href="{{ route('admin.systems.sso', $sys) }}" target="_blank" class="rounded-full bg-indigo-50 hover:bg-indigo-100 px-3 py-1 text-[11px] font-semibold text-indigo-700 transition">SSO &#8599;</a>
                                <form method="POST" action="{{ route('admin.systems.check', $sys) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded-full bg-blue-50 hover:bg-blue-100 px-3 py-1 text-[11px] font-semibold text-blue-700 transition">Probe</button>
                                </form>
                                <a href="{{ route('admin.systems.show', $sys) }}" class="rounded-full border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1 text-[11px] font-semibold text-slate-700 transition">Inspect</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-slate-500">No systems registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Active Incidents & Crashes --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Active Incidents ({{ $totals['open_incidents'] }})</h2>
            <a href="{{ route('admin.incidents.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View All &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($openIncidents as $inc)
                <div class="p-4 px-6 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full border {{ $inc->severity === 'critical' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">{{ $inc->severity }}</span>
                            <span class="text-xs font-medium text-slate-500">{{ $inc->system->name }} &middot; {{ $inc->source }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-900">{{ $inc->title }}</div>
                        @if($inc->message)
                            <div class="text-[11px] text-slate-600 line-clamp-2">{{ $inc->message }}</div>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.incidents.update', $inc) }}" class="shrink-0">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="resolved">
                        <button type="submit" class="rounded-full bg-emerald-50 hover:bg-emerald-100 px-3 py-1 text-[11px] font-semibold text-emerald-700 transition">Resolve</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-xs font-medium text-emerald-700 bg-emerald-50/40">No open incidents right now.</div>
            @endforelse
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Error Logs &amp; App Crashes (.exe / .apk)</h2>
            <a href="{{ route('admin.incidents.index') }}#errors" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Triage All &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentErrors as $err)
                <div class="p-4 px-6 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full border {{ in_array($err->level, ['critical', 'crash']) ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">{{ $err->level }}</span>
                            <span class="text-[11px] rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-700">{{ $err->platformLabel() }}</span>
                            <span class="text-xs text-slate-500">{{ $err->system->name }} {{ $err->app_version ? 'v'.$err->app_version : '' }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-900 truncate">{{ $err->message }}</div>
                        <div class="text-[11px] text-slate-500">{{ $err->occurrences }}x &middot; last seen {{ $err->last_seen_at->diffForHumans() }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.errors.update', $err) }}" class="shrink-0">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="resolved">
                        <button type="submit" class="rounded-full bg-slate-100 hover:bg-slate-200 px-3 py-1 text-[11px] font-semibold text-slate-700 transition">Resolve</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">No open error logs or app crashes reported.</div>
            @endforelse
        </div>
    </section>
</div>

{{-- Crons, Backups, and Releases --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Cron Jobs</h2>
            <a href="{{ route('admin.infrastructure.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Manage &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($crons as $cron)
                <div class="px-5 py-3.5 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-semibold text-slate-900 truncate">{{ $cron->name }}</div>
                        <div class="text-[11px] text-slate-500">{{ $cron->system->name }} &middot; <span class="font-mono">{{ $cron->schedule_expression }}</span></div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold uppercase shrink-0
                        {{ $cron->last_status === 'ok' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($cron->last_status === 'pending' ? 'bg-slate-100 text-slate-600 border-slate-200' : 'bg-rose-50 text-rose-700 border-rose-200') }}">
                        {{ $cron->last_status }}
                    </span>
                </div>
            @empty
                <div class="p-5 text-center text-xs text-slate-500">No cron monitors configured.</div>
            @endforelse
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Recent Backups</h2>
            <a href="{{ route('admin.infrastructure.index') }}#backups" class="text-xs font-semibold text-blue-600 hover:text-blue-700">History &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentBackups as $b)
                <div class="px-5 py-3.5 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-semibold text-slate-900 truncate">{{ $b->system->name }} ({{ $b->backup_type }})</div>
                        <div class="text-[11px] text-slate-500">{{ number_format($b->size_mb, 1) }} MB &middot; {{ $b->ran_at->diffForHumans() }}</div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold uppercase shrink-0 {{ $b->status === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                        {{ $b->status }}
                    </span>
                </div>
            @empty
                <div class="p-5 text-center text-xs text-slate-500">No backup logs reported yet.</div>
            @endforelse
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Latest Releases &amp; Versions</h2>
            <a href="{{ route('admin.releases.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Releases &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($topReleases as $rel)
                <div class="px-5 py-3.5 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-semibold text-slate-900 truncate">{{ $rel->system->name }} &middot; {{ $rel->platformLabel() }}</div>
                        <div class="text-[11px] text-slate-500 font-mono">v{{ $rel->version }} &middot; {{ $rel->formattedSize() }}</div>
                    </div>
                    <span class="rounded-full bg-blue-50 text-blue-700 px-2.5 py-0.5 text-[11px] font-semibold shrink-0 tabular-nums">{{ number_format($rel->download_count) }} dl</span>
                </div>
            @empty
                <div class="p-5 text-center text-xs text-slate-500">No releases uploaded yet.</div>
            @endforelse

            @if(!empty($appVersionMap))
                <div class="px-5 py-3.5 bg-slate-50/70 space-y-1.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Active Client Versions</div>
                    @foreach(array_slice($appVersionMap, 0, 5, true) as $label => $cnt)
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-700 truncate">{{ $label }}</span>
                            <span class="font-mono font-semibold text-emerald-600">{{ $cnt }} active</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>

<script>
let currentStatusFilter = 'all';
function setStatusFilter(filter, btn) {
    currentStatusFilter = filter;
    document.querySelectorAll('#status-filter-pills .filter-pill').forEach(el => {
        el.className = 'filter-pill rounded-full px-4 py-1.5 text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition';
    });
    btn.className = 'filter-pill rounded-full px-4 py-1.5 text-xs font-semibold bg-blue-600 text-white shadow-xs transition';
    filterSystemsTable();
}

function filterSystemsTable() {
    const q = (document.getElementById('system-search').value || '').toLowerCase().trim();
    document.querySelectorAll('#systems-matrix-body .system-row').forEach(row => {
        const matchesSearch = row.dataset.search.includes(q);
        const st = row.dataset.status;
        const matchesStatus = currentStatusFilter === 'all'
            || (currentStatusFilter === 'operational' && st === 'operational')
            || (currentStatusFilter === 'issue' && st !== 'operational');
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}

if (typeof Chart !== 'undefined') {
    const latencyLabels = @json($charts['latencyLabels']);
    const latencyValues = @json($charts['latencyValues']);
    const latencySystems = @json($charts['latencySystems']);

    const latCtx = document.getElementById('latencyChart');
    if (latCtx && latencyValues.length > 0) {
        new Chart(latCtx, {
            type: 'line',
            data: {
                labels: latencyLabels,
                datasets: [{
                    label: 'Response Time (ms)',
                    data: latencyValues,
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.38,
                    pointRadius: 3.5,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#2563EB',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => latencySystems[items[0].dataIndex] + ' (' + items[0].label + ')',
                            label: (item) => item.parsed.y + ' ms'
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748B', font: { size: 11 } } },
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { color: '#64748B', font: { size: 11 } } }
                }
            }
        });
    }

    const dlCtx = document.getElementById('downloadsChart');
    if (dlCtx) {
        new Chart(dlCtx, {
            type: 'bar',
            data: {
                labels: @json($charts['downloads7dLabels']),
                datasets: [{
                    label: 'Downloads',
                    data: @json($charts['downloads7dValues']),
                    backgroundColor: '#2563EB',
                    borderRadius: 8,
                    maxBarThickness: 28,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748B', font: { size: 11 } } },
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { precision: 0, color: '#64748B', font: { size: 11 } } }
                }
            }
        });
    }
}
</script>
@endsection
