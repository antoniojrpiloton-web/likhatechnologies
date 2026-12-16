@extends('layouts.public')

@section('title', 'Live System Status — AnMari Technologies')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="rounded-2xl p-6 mb-8 border {{ $allOperational ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
            <div class="flex items-center gap-3">
                <span class="w-3.5 h-3.5 rounded-full {{ $allOperational ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                <h1 class="text-xl font-extrabold {{ $allOperational ? 'text-emerald-900' : 'text-amber-900' }}">
                    {{ $allOperational ? 'All Systems Operational' : 'Active Service Alerts Detected' }}
                </h1>
            </div>
            <p class="text-sm {{ $allOperational ? 'text-emerald-800' : 'text-amber-800' }} mt-1">
                Automated uptime, latency, and SSL certificate monitoring across all AnMari Technologies platforms.
            </p>
        </div>

        <div class="space-y-4">
            @foreach($systems as $system)
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">{{ $system->name }}</h2>
                            <p class="text-xs text-slate-500 font-mono">{{ $system->base_url }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <div class="text-xs text-slate-500">30-Day Uptime</div>
                                <div class="text-sm font-extrabold text-slate-900">{{ number_format($system->uptime_30d, 2) }}%</div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $system->status === 'operational' ? 'bg-emerald-100 text-emerald-800' : ($system->status === 'degraded' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($system->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Mini uptime bars -->
                    <div class="mt-4 flex items-center gap-1">
                        @php $checks = $system->healthChecks->reverse()->values(); @endphp
                        @forelse($checks as $chk)
                            <div class="h-6 flex-1 rounded-sm {{ $chk->is_up ? 'bg-emerald-500' : 'bg-red-500' }}" title="{{ $chk->checked_at->format('M d H:i') }} — {{ $chk->is_up ? $chk->response_time_ms . 'ms' : 'DOWN' }}"></div>
                        @empty
                            <div class="h-6 flex-1 rounded-sm bg-emerald-400/60"></div>
                        @endforelse
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between text-xs text-slate-500">
                        <span>Latency: {{ $system->last_response_ms ? $system->last_response_ms . ' ms' : 'Pending first check' }}</span>
                        <span>Last checked: {{ $system->last_checked_at ? $system->last_checked_at->diffForHumans() : 'Not yet checked' }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Recent Incidents -->
        <div class="mt-10">
            <h2 class="text-lg font-extrabold text-slate-900 mb-4">Recent Incidents &amp; Notices</h2>
            @if($recentIncidents->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                    No incidents reported.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentIncidents as $inc)
                        <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-blue-700">{{ $inc->system->name }}</span>
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $inc->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($inc->status) }}
                                    </span>
                                </div>
                                <div class="font-bold text-slate-900 text-sm mt-1">{{ $inc->title }}</div>
                                @if($inc->message)
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $inc->message }}</p>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 shrink-0">{{ $inc->created_at->diffForHumans() }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
