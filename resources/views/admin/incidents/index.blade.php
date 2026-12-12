@extends('layouts.admin')

@section('title', 'Incidents & Crash Logs — Likha Hub')
@section('header', 'Incidents, Error Logs & App Crash Center')

@section('content')
{{-- Filters --}}
<form method="GET" action="{{ route('admin.incidents.index') }}" class="flex flex-wrap items-center gap-3 text-xs">
    <select name="system_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 font-medium text-slate-700 shadow-xs">
        <option value="">All Systems</option>
        @foreach($systems as $sys)
            <option value="{{ $sys->id }}" @selected(request('system_id') == $sys->id)>{{ $sys->name }}</option>
        @endforeach
    </select>
    <select name="incident_status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 font-medium text-slate-700 shadow-xs">
        <option value="">All Incident Statuses</option>
        <option value="open" @selected(request('incident_status') === 'open')>Open</option>
        <option value="investigating" @selected(request('incident_status') === 'investigating')>Investigating</option>
        <option value="resolved" @selected(request('incident_status') === 'resolved')>Resolved</option>
    </select>
    <select name="platform" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 font-medium text-slate-700 shadow-xs">
        <option value="">All Crash/Error Platforms</option>
        <option value="web" @selected(request('platform') === 'web')>Web</option>
        <option value="api" @selected(request('platform') === 'api')>API</option>
        <option value="worker" @selected(request('platform') === 'worker')>Queue Worker</option>
        <option value="windows_exe" @selected(request('platform') === 'windows_exe')>Windows (.exe)</option>
        <option value="android_apk" @selected(request('platform') === 'android_apk')>Android (.apk)</option>
    </select>
</form>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Incidents List --}}
    <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h2 class="font-display text-sm font-bold text-slate-900">System Incidents</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($incidents as $inc)
                <div class="p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded border {{ $inc->severity === 'critical' ? 'bg-rose-50 text-rose-700 border-rose-200' : ($inc->severity === 'warning' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-blue-50 text-blue-700 border-blue-200') }}">{{ $inc->severity }}</span>
                            <span class="text-xs font-semibold text-slate-700">{{ $inc->system->name }}</span>
                            <span class="text-[11px] text-slate-500">{{ $inc->source }} &middot; {{ $inc->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm font-semibold text-slate-900">{{ $inc->title }}</div>
                        @if($inc->message)
                            <div class="text-xs text-slate-600">{{ $inc->message }}</div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.incidents.update', $inc) }}" class="flex items-center gap-2 shrink-0">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700">
                            @foreach(['open', 'investigating', 'resolved'] as $st)
                                <option value="{{ $st }}" @selected($inc->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">No incidents found.</div>
            @endforelse
        </div>
    </section>

    {{-- Log Manual Incident --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 h-fit space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">Log Manual Incident / Maintenance</h2>
        <form method="POST" action="{{ route('admin.incidents.store') }}" class="space-y-3 text-xs">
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
                <label class="block font-semibold text-slate-700 mb-1">Severity *</label>
                <select name="severity" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    <option value="info">Info / Maintenance</option>
                    <option value="warning" selected>Warning</option>
                    <option value="critical">Critical Outage</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Title *</label>
                <input type="text" name="title" required placeholder="e.g. Scheduled database migration" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Details</label>
                <textarea name="message" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900"></textarea>
            </div>
            <label class="flex items-center gap-2 text-slate-700 font-medium">
                <input type="checkbox" name="notify_channels" value="1" checked class="rounded border-slate-300 text-blue-600"> Dispatch to Alert Channels
            </label>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-xs font-semibold text-white shadow-xs">Create Incident</button>
        </form>
    </section>
</div>

{{-- Error Logs & App Crashes --}}
<section id="errors" class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
    <div class="px-5 py-4 border-b border-slate-200/80">
        <h2 class="font-display text-sm font-bold text-slate-900">Grouped Error Logs &amp; Client App Crashes (.exe / .apk / web)</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($errorLogs as $err)
            <div class="p-4 space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded border {{ in_array($err->level, ['critical', 'crash']) ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">{{ $err->level }}</span>
                            <span class="text-[11px] rounded bg-slate-100 px-2 py-0.5 font-medium text-slate-700">{{ $err->platformLabel() }}</span>
                            <span class="text-xs text-blue-600 font-semibold">{{ $err->system->name }} {{ $err->app_version ? 'v'.$err->app_version : '' }}</span>
                            <span class="text-xs font-mono font-semibold text-rose-600">{{ $err->occurrences }}x</span>
                            <span class="text-[11px] text-slate-400">Last seen {{ $err->last_seen_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm font-semibold text-slate-900">{{ $err->message }}</div>
                        @if($err->exception_class || $err->file)
                            <div class="text-[11px] font-mono text-slate-500">{{ $err->exception_class }} {{ $err->file ? "in {$err->file}:{$err->line}" : '' }}</div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.errors.update', $err) }}" class="shrink-0">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700">
                            @foreach(['open', 'acknowledged', 'resolved'] as $st)
                                <option value="{{ $st }}" @selected($err->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if($err->stack_trace || $err->device_info)
                    <details class="text-xs">
                        <summary class="cursor-pointer font-medium text-blue-600 hover:text-blue-700">View stack trace &amp; device info</summary>
                        <div class="mt-2 rounded-xl bg-slate-50 border border-slate-200 p-3 space-y-2 overflow-x-auto">
                            @if($err->device_info)
                                <div class="text-[11px] font-mono text-indigo-700">Device: {{ json_encode($err->device_info) }}</div>
                            @endif
                            @if($err->stack_trace)
                                <pre class="text-[11px] font-mono text-slate-700 whitespace-pre-wrap">{{ $err->stack_trace }}</pre>
                            @endif
                        </div>
                    </details>
                @endif
            </div>
        @empty
            <div class="p-6 text-center text-xs text-slate-500">No error logs or app crashes reported yet.</div>
        @endforelse
    </div>
</section>
@endsection
