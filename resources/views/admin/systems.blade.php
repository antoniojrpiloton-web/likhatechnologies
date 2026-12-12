@extends('layouts.admin')

@section('title', 'Managed Systems — Likha Command Center')
@section('header', 'Managed Company Systems')

@section('content')
    <!-- Add New System Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-slate-900 mb-4">Register New Company System</h2>
        <form method="POST" action="{{ route('admin.systems.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">System Name *</label>
                <input type="text" name="name" required placeholder="e.g. LikhaHRIS or LikhaSchool" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                <input type="text" name="category" required placeholder="e.g. Retail POS, HRIS, ERP, Clinic" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" placeholder="Short summary for public site" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Base URL *</label>
                <input type="url" name="base_url" required placeholder="https://hris.likhatechnologies.online" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Health Check URL *</label>
                <input type="url" name="health_url" required placeholder="https://hris.likhatechnologies.online/up" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-3">
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 mb-2">
                    <input type="checkbox" name="is_public" value="1" checked class="rounded border-slate-300">
                    Show on Public Site
                </label>
                <button type="submit" class="ml-auto px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm">
                    + Add &amp; Monitor
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Systems List -->
    <div class="space-y-4">
        @foreach($systems as $s)
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full {{ $s->status === 'operational' ? 'bg-emerald-500' : ($s->status === 'degraded' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                            <h3 class="text-lg font-extrabold text-slate-900">{{ $s->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">{{ $s->category }}</span>
                        </div>
                        <p class="text-xs font-mono text-slate-500 mt-1">{{ $s->base_url }} · Health: {{ $s->health_url }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.systems.check', $s) }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold">Check Now</button>
                        </form>
                        <form method="POST" action="{{ route('admin.systems.delete', $s) }}" onsubmit="return confirm('Delete {{ $s->name }} from monitoring?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div class="text-xs text-slate-600">
                        <span class="font-bold text-slate-800">Telemetry API Key (`X-Likha-Key`):</span>
                        <code class="ml-1.5 px-2 py-0.5 rounded bg-white border border-slate-200 font-mono text-blue-800 select-all">{{ $s->telemetry_api_key }}</code>
                    </div>
                    <div class="text-xs text-slate-500">
                        Uptime: <strong>{{ number_format($s->uptime_30d, 2) }}%</strong> · Latency: <strong>{{ $s->last_response_ms ?? '—' }}ms</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
