@extends('layouts.admin')

@section('title', 'Incidents & Alerts — Likha Command Center')
@section('header', 'Incidents, Error Logs & Service Alerts')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-slate-900 mb-4">Log Manual Incident or Maintenance Notice</h2>
        <form method="POST" action="{{ route('admin.incidents.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">System *</label>
                <select name="managed_system_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($systems as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Severity *</label>
                <select name="severity" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="info">Info / Maintenance</option>
                    <option value="warning">Warning</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Title *</label>
                <input type="text" name="title" required placeholder="e.g. Scheduled database maintenance" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-3">
                <input type="text" name="message" placeholder="Additional details..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <button type="submit" class="w-full py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm">Post Notice</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100">
        @forelse($incidents as $inc)
            <div class="p-5 flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $inc->severity === 'critical' ? 'bg-red-100 text-red-700' : ($inc->severity === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-700') }}">{{ $inc->severity }}</span>
                        <span class="text-xs font-bold text-slate-700">{{ $inc->system->name }}</span>
                        <span class="text-xs text-slate-400">via {{ $inc->source }}</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $inc->status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-800' }}">{{ ucfirst($inc->status) }}</span>
                    </div>
                    <div class="font-extrabold text-slate-900 mt-1.5">{{ $inc->title }}</div>
                    @if($inc->message)
                        <p class="text-sm text-slate-600 mt-1">{{ $inc->message }}</p>
                    @endif
                    <div class="text-xs text-slate-400 mt-1.5">
                        Reported {{ $inc->created_at->format('M d, Y h:i A') }}
                        @if($inc->resolved_at)
                            · Resolved {{ $inc->resolved_at->format('M d, Y h:i A') }}
                        @endif
                    </div>
                </div>
                @if($inc->status !== 'resolved')
                    <form method="POST" action="{{ route('admin.incidents.resolve', $inc) }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold">Mark Resolved</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-500">No incidents recorded.</div>
        @endforelse
    </div>
@endsection
