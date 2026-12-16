@extends('layouts.public')

@section('title', $system->name . ' Status — AnMari Technologies')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <a href="{{ route('home') }}" class="text-xs font-medium text-slate-500 hover:text-blue-600">&larr; Back to All Systems</a>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="h-3 w-3 rounded-full" style="background-color: {{ $system->accent_color ?: '#2563EB' }}"></span>
                <h1 class="font-display text-2xl font-bold text-slate-900">{{ $system->name }}</h1>
                <span class="text-xs font-medium rounded-md bg-slate-100 px-2.5 py-0.5 text-slate-600">{{ $system->category }}</span>
            </div>
            @if($system->description)
                <p class="text-sm text-slate-600 mt-2 max-w-2xl leading-relaxed">{{ $system->description }}</p>
            @endif
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ $system->base_url }}" target="_blank" rel="noopener" class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition">
                Launch App &#8599;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Current Status</div>
            <div class="font-display text-lg font-bold mt-1 {{ $system->status === 'operational' ? 'text-emerald-600' : ($system->status === 'down' ? 'text-rose-600' : 'text-amber-600') }}">
                {{ ucfirst($system->status) }}
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="text-xs font-medium text-slate-500">30-Day Uptime</div>
            <div class="font-display text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ number_format($system->uptime_30d, 2) }}%</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Response Latency</div>
            <div class="font-display text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ $system->last_response_ms ? $system->last_response_ms . ' ms' : '—' }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="text-xs font-medium text-slate-500">SSL Certificate</div>
            <div class="font-display text-lg font-bold text-slate-900 mt-1 tabular-nums">
                {{ $system->sslDaysRemaining() !== null ? $system->sslDaysRemaining() . ' days' : '—' }}
            </div>
        </div>
    </div>

    {{-- Recent Checks --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-3 shadow-xs">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Recent Health Checks (Last 48 Probes)</h2>
            <span class="text-xs text-slate-500">Last checked: {{ optional($system->last_checked_at)->diffForHumans() ?? 'Not yet checked' }}</span>
        </div>
        <div class="flex items-end gap-1 h-14">
            @foreach($system->healthChecks->reverse() as $chk)
                @php
                    $barH = min(100, max(18, (int) round(($chk->response_time_ms / 2500) * 100)));
                @endphp
                <div title="{{ $chk->checked_at->format('M d H:i') }} | HTTP {{ $chk->status_code ?? 'ERR' }} | {{ $chk->response_time_ms }}ms"
                     class="flex-1 rounded-t-sm {{ $chk->is_up ? ($chk->response_time_ms > 2500 ? 'bg-amber-400' : 'bg-emerald-500') : 'bg-rose-500' }}"
                     style="height: {{ $chk->is_up ? $barH : 100 }}%"></div>
            @endforeach
            @if($system->healthChecks->isEmpty())
                <div class="text-xs text-slate-400">No health checks recorded yet.</div>
            @endif
        </div>
    </div>

    {{-- Installers --}}
    @if($system->releases->isNotEmpty())
        <div class="space-y-3">
            <h2 class="font-display text-sm font-bold text-slate-900">Official Installers for {{ $system->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($system->releases->where('is_latest', true) as $release)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 flex items-center justify-between gap-4 shadow-xs">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $release->platformLabel() }} <span class="font-mono text-xs text-emerald-600">v{{ $release->version }}</span></div>
                            <div class="text-xs text-slate-500">{{ $release->file_name }} &middot; {{ $release->formattedSize() }}</div>
                        </div>
                        <a href="{{ route('downloads.file', $release) }}" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-2 text-xs font-semibold text-white shrink-0">
                            Download
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Incidents --}}
    <div class="space-y-3">
        <h2 class="font-display text-sm font-bold text-slate-900">Incident History</h2>
        <div class="rounded-2xl border border-slate-200 bg-white divide-y divide-slate-100 shadow-xs">
            @forelse($system->incidents as $inc)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">{{ $inc->title }}</div>
                        @if($inc->message)
                            <div class="text-xs text-slate-600 mt-0.5">{{ $inc->message }}</div>
                        @endif
                    </div>
                    <div class="text-right text-xs shrink-0">
                        <div class="font-semibold {{ $inc->status === 'resolved' ? 'text-emerald-600' : 'text-amber-600' }}">{{ ucfirst($inc->status) }}</div>
                        <div class="text-slate-400">{{ $inc->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">No incidents recorded for {{ $system->name }}.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
