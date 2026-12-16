@extends('layouts.public')

@section('title', 'AnMari Technologies — Enterprise Software, Cloud SaaS & Mobile Solutions')

@section('content')
{{-- 1. Flagship Corporate Hero --}}
<section class="relative overflow-hidden bg-white border-b border-slate-200/80">
    {{-- Subtle architectural grid + soft blue/indigo ambient glow --}}
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,#e2e8f02e_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f02e_1px,transparent_1px)] bg-[size:40px_40px]"></div>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(37,99,235,0.12),_transparent_55%),radial-gradient(ellipse_at_bottom_left,_rgba(79,70,229,0.08),_transparent_50%)]"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 sm:py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Left: Compelling Headline & CTAs --}}
            <div class="lg:col-span-7 space-y-5 sm:space-y-6">
                <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 border border-blue-200/80 px-3 py-1.5 text-[11px] sm:text-xs font-semibold text-blue-700">
                    <span class="h-2 w-2 rounded-full shrink-0 {{ $overallStatus === 'operational' ? 'bg-emerald-500' : 'bg-amber-500' }} animate-pulse"></span>
                    <span>Philippine-Engineered Software &middot; {{ number_format($stats['avg_uptime'], 2) }}% Cloud Uptime</span>
                </div>

                <h1 class="font-display text-3xl sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                    Smart Software That Runs Your Business — <span class="text-blue-600">Online or Offline</span>.
                </h1>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
                    <strong class="text-slate-900">AnMari Technologies</strong> builds commercial-ready <strong class="text-slate-800">Cloud SaaS platforms</strong>, <strong class="text-slate-800">Windows desktop apps (.exe)</strong>, and <strong class="text-slate-800">Android mobile terminals (.apk)</strong> designed to eliminate manual bottlenecks, prevent downtime, and scale effortlessly across branches.
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 pt-1">
                    <a href="#contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-600 hover:bg-blue-700 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition">
                        Schedule a Free Demo
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="#systems" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 px-6 py-3.5 text-sm font-semibold text-slate-800 shadow-2xs transition">
                        Explore Our Platforms
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-xs text-slate-500 font-medium">
                    <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Works Even Without Internet</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Web + Windows .EXE + Android .APK</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Dedicated Local Support</span>
                </div>
            </div>

            {{-- Right: Signature Royal-Blue Ecosystem Card --}}
            <div class="lg:col-span-5">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] p-5 sm:p-7 text-white shadow-2xl shadow-blue-600/25">
                    <div class="pointer-events-none absolute -top-16 -right-12 h-60 w-60 rounded-full bg-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-24 left-6 h-56 w-56 rounded-full bg-sky-300/15"></div>

                    <div class="relative z-10 space-y-5 sm:space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-blue-100/90">Unified Ecosystem</div>
                                <div class="font-display text-xl sm:text-3xl font-extrabold mt-0.5">One Cloud. Every Device.</div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 border border-white/25 backdrop-blur-md px-3 py-1 text-[11px] font-semibold shrink-0">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                                Live Sync
                            </span>
                        </div>

                        {{-- 3-Platform Visual Tiles inside Glass Card --}}
                        <div class="space-y-2.5">
                            <div class="rounded-2xl bg-white/12 border border-white/20 backdrop-blur-md px-4 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center">
                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Cloud Web Portal</div>
                                        <div class="text-[11px] text-blue-100/80">Multi-branch analytics &amp; control</div>
                                    </div>
                                </div>
                                <span class="text-[11px] font-mono font-semibold text-emerald-300">{{ number_format($stats['avg_uptime'], 2) }}%</span>
                            </div>

                            <div class="rounded-2xl bg-white/12 border border-white/20 backdrop-blur-md px-4 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center">
                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Windows Desktop (.EXE)</div>
                                        <div class="text-[11px] text-blue-100/80">Offline SQLite + thermal printing</div>
                                    </div>
                                </div>
                                <span class="text-[11px] font-semibold text-blue-100">Ready</span>
                            </div>

                            <div class="rounded-2xl bg-white/12 border border-white/20 backdrop-blur-md px-4 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center">
                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Android Mobile (.APK)</div>
                                        <div class="text-[11px] text-blue-100/80">Camera barcode &amp; mobile counter</div>
                                    </div>
                                </div>
                                <span class="text-[11px] font-semibold text-amber-200">{{ number_format($stats['total_downloads']) }}+ dl</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Industries We Empower Strip --}}
<section class="border-b border-slate-200/80 bg-white/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-wrap items-center justify-center sm:justify-between gap-4 text-xs font-semibold text-slate-500">
            <span class="uppercase tracking-wider text-[11px] text-slate-400">Trusted Across Industries:</span>
            <div class="flex flex-wrap items-center justify-center gap-2.5">
                @foreach(['Retail & Grocery', 'Pharmacies & Hardware', 'Cafes & Food Service', 'Schools & Campuses', 'Multi-Branch Enterprises'] as $ind)
                    <span class="rounded-full bg-white border border-slate-200/90 px-3.5 py-1 text-slate-700 shadow-2xs">{{ $ind }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-16 sm:space-y-24">
    {{-- 3. Core Capabilities --}}
    <section id="solutions" class="space-y-8">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <div class="text-xs font-bold uppercase tracking-wider text-blue-600">What We Build</div>
            <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Complete Software Solutions Under One Roof</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                We don't just deliver code — we deliver fast, intuitive platforms engineered around real daily operations.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-3xl bg-white border border-slate-200/80 p-6 space-y-4 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:shadow-lg hover:-translate-y-0.5 transition">
                <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-display text-base font-bold text-slate-900">Cloud SaaS Platforms</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Multi-tenant web systems with branch management, role-based access, subscription billing, and live executive reports.</p>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200/80 p-6 space-y-4 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:shadow-lg hover:-translate-y-0.5 transition">
                <div class="h-12 w-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-display text-base font-bold text-slate-900">Windows Desktop (.EXE)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Lightning-fast desktop apps with offline SQLite database, thermal receipt printing, barcode scanners, and automatic cloud sync.</p>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200/80 p-6 space-y-4 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:shadow-lg hover:-translate-y-0.5 transition">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-display text-base font-bold text-slate-900">Android Mobile (.APK)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Modern mobile POS and field apps with camera barcode scanning, biometric lock, shift cash tracking, and offline queues.</p>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200/80 p-6 space-y-4 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:shadow-lg hover:-translate-y-0.5 transition">
                <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                </div>
                <div class="space-y-2">
                    <h3 class="font-display text-base font-bold text-slate-900">Custom Business Systems</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Tailored enterprise &amp; school systems with NFC/QR attendance, SMS alerts, BIR-ready reports, and third-party APIs.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Flagship Company Systems (Dynamic Product Showcase) --}}
    <section id="systems" class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <div class="text-xs font-bold uppercase tracking-wider text-blue-600">Our Platforms</div>
                <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Flagship Systems Built by Likha</h2>
                <p class="text-sm text-slate-600">Battle-tested platforms actively monitored 24/7 with transparent uptime and verified installers.</p>
            </div>
            <a href="{{ route('downloads.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">View All Official Downloads &rarr;</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($systems as $system)
                @php
                    $statusBadge = match($system->status) {
                        'operational' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Operational'],
                        'degraded' => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'Degraded'],
                        'maintenance' => ['bg-sky-50 text-sky-700 border-sky-200', 'bg-sky-500', 'Maintenance'],
                        default => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500', 'Offline'],
                    };
                @endphp
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-7 flex flex-col justify-between gap-6 shadow-[0_2px_14px_rgba(15,23,42,0.04)] hover:shadow-xl hover:border-blue-200 transition">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="h-12 w-12 rounded-2xl flex items-center justify-center font-display font-extrabold text-base text-white shrink-0 shadow-sm" style="background-color: {{ $system->accent_color ?: '#2563EB' }}">
                                    {{ strtoupper(substr($system->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="font-display text-lg font-bold text-slate-900">{{ $system->name }}</h3>
                                        <span class="text-[11px] font-semibold rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-600">{{ $system->category }}</span>
                                    </div>
                                    @if($system->tagline)
                                        <p class="text-xs font-semibold text-blue-600 mt-0.5">{{ $system->tagline }}</p>
                                    @endif
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold shrink-0 {{ $statusBadge[0] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusBadge[1] }}"></span>
                                {{ $statusBadge[2] }}
                            </span>
                        </div>

                        @if($system->description)
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $system->description }}</p>
                        @endif

                        {{-- Compact 24-probe Uptime Trust Strip --}}
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5 space-y-2">
                            <div class="flex items-center gap-1 h-4">
                                @php $checks = $system->healthChecks->reverse()->values(); @endphp
                                @for($i = 0; $i < 24; $i++)
                                    @php $chk = $checks->get($i); @endphp
                                    @if($chk)
                                        <div title="{{ $chk->checked_at->format('M d H:i') }} — {{ $chk->is_up ? 'UP' : 'DOWN' }} ({{ $chk->response_time_ms }}ms)"
                                             class="flex-1 h-full rounded-xs {{ $chk->is_up ? ($chk->response_time_ms > 2500 ? 'bg-amber-400' : 'bg-emerald-500') : 'bg-rose-500' }}"></div>
                                    @else
                                        <div class="flex-1 h-full rounded-xs bg-slate-200/70"></div>
                                    @endif
                                @endfor
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500 tabular-nums">
                                <span>30-Day Uptime: <strong class="text-slate-800">{{ number_format($system->uptime_30d, 2) }}%</strong></span>
                                <span>Latency: <strong class="font-mono text-slate-800">{{ $system->last_response_ms ? $system->last_response_ms . ' ms' : 'Live' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <a href="{{ $system->base_url }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition">
                                Visit Platform &#8599;
                            </a>
                            @if($system->releases->isNotEmpty())
                                <a href="{{ route('downloads.index', ['system' => $system->slug]) }}"
                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition">
                                    Download App
                                </a>
                            @endif
                        </div>
                        <a href="{{ route('systems.public.show', $system->slug) }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600">
                            Status &amp; Details &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                    Systems showcase coming soon.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 5. How We Deliver (3-Step Client Journey) --}}
    <section id="process" class="rounded-3xl bg-white border border-slate-200/80 p-5 sm:p-8 lg:p-12 shadow-[0_2px_14px_rgba(15,23,42,0.03)] space-y-8 sm:space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <div class="text-xs font-bold uppercase tracking-wider text-blue-600">How It Works</div>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">From Demo to Full Launch in Days — Not Months</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-slate-50/90 border border-slate-100 p-6 space-y-3">
                <div class="h-10 w-10 rounded-xl bg-blue-600 text-white font-display font-extrabold text-sm flex items-center justify-center shadow-sm shadow-blue-600/20">01</div>
                <h3 class="font-display text-base font-bold text-slate-900">Discovery &amp; Live Demo</h3>
                <p class="text-xs text-slate-600 leading-relaxed">We walk you through our platforms live, map your exact store or institutional workflow, and recommend the right setup.</p>
            </div>

            <div class="rounded-2xl bg-slate-50/90 border border-slate-100 p-6 space-y-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-600 text-white font-display font-extrabold text-sm flex items-center justify-center shadow-sm shadow-emerald-600/20">02</div>
                <h3 class="font-display text-base font-bold text-slate-900">Fast Rollout &amp; Training</h3>
                <p class="text-xs text-slate-600 leading-relaxed">We deploy your cloud tenant, install desktop (.exe) and Android (.apk) terminals, configure printers/scanners, and train your staff.</p>
            </div>

            <div class="rounded-2xl bg-slate-50/90 border border-slate-100 p-6 space-y-3">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 text-white font-display font-extrabold text-sm flex items-center justify-center shadow-sm shadow-indigo-600/20">03</div>
                <h3 class="font-display text-base font-bold text-slate-900">24/7 Monitoring &amp; Care</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Your system stays backed up, monitored around the clock, and updated seamlessly — with responsive local technical support whenever you need us.</p>
            </div>
        </div>
    </section>

    {{-- 6. Official Software Downloads (.exe & .apk) --}}
    @if($latestReleases->isNotEmpty())
        <section class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div class="space-y-1.5">
                    <div class="text-xs font-bold uppercase tracking-wider text-blue-600">Official Downloads</div>
                    <h2 class="font-display text-2xl font-extrabold text-slate-900">Desktop (.EXE) &amp; Mobile (.APK) Installers</h2>
                </div>
                <a href="{{ route('downloads.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">All Releases &amp; Checksums &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($latestReleases as $release)
                    @php $isWin = str_contains($release->platform, 'windows'); $isAnd = str_contains($release->platform, 'android'); @endphp
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-5 flex flex-col justify-between gap-4 shadow-[0_2px_12px_rgba(15,23,42,0.03)] hover:shadow-md transition">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-11 rounded-2xl {{ $isWin ? 'bg-blue-50 text-blue-600' : ($isAnd ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-600') }} flex items-center justify-center shrink-0">
                                        @if($isWin)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5.557L10.355 4.5v7.125H3V5.557zm0 12.886L10.355 19.5v-7.125H3v6.068zm8.145 1.167L21 21v-8.625h-9.855v7.235zm0-15.22v7.235H21V3l-9.855 1.39z"/></svg>
                                        @elseif($isAnd)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.523 15.341a.75.75 0 110-1.5.75.75 0 010 1.5zm-11.046 0a.75.75 0 110-1.5.75.75 0 010 1.5zm11.405-6.02l1.997-3.46a.416.416 0 00-.152-.567.416.416 0 00-.568.152l-2.022 3.503C15.654 8.27 13.88 7.89 12 7.89s-3.654.38-5.137 1.059L4.841 5.446a.416.416 0 00-.568-.152.416.416 0 00-.152.567l1.997 3.46C2.688 11.186.343 14.658 0 18.761h24c-.343-4.103-2.688-7.575-6.118-9.44z"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-blue-600">{{ $release->system->name }}</div>
                                        <div class="font-display text-sm font-bold text-slate-900">{{ $release->platformLabel() }}</div>
                                    </div>
                                </div>
                                <span class="text-[11px] rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-700 font-mono font-semibold">v{{ $release->version }}</span>
                            </div>

                            @if($release->release_notes)
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $release->release_notes }}</p>
                            @endif
                        </div>

                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between text-[11px] text-slate-500 tabular-nums">
                                <span>{{ $release->formattedSize() }}</span>
                                <span>{{ number_format($release->download_count) }} downloads</span>
                            </div>
                            <a href="{{ route('downloads.file', $release) }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white shadow-xs transition">
                                Download {{ $isWin ? 'Windows .EXE' : ($isAnd ? 'Android .APK' : 'Installer') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 7. Interactive Client Inquiry & Demo Request Section --}}
    <section id="contact" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-5 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] p-6 sm:p-8 text-white shadow-xl shadow-blue-600/20 flex flex-col justify-between gap-6">
            <div class="pointer-events-none absolute -top-16 -right-12 h-56 w-56 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-20 left-8 h-52 w-52 rounded-full bg-sky-300/15"></div>

            <div class="relative z-10 space-y-4">
                <span class="inline-block rounded-full bg-white/15 border border-white/25 px-3.5 py-1 text-xs font-semibold">Let's Build Together</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold leading-tight">Ready to modernize your business operations?</h2>
                <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                    Tell us about your business or project. We'll schedule a personalized walkthrough and show you how AnMari Technologies can save hours every day.
                </p>
            </div>

            <div class="relative z-10 space-y-3 text-xs pt-4 border-t border-white/15">
                <div class="flex items-center gap-2.5 text-blue-100">
                    <svg class="h-4 w-4 text-emerald-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Free live product walkthrough &amp; consultation
                </div>
                <div class="flex items-center gap-2.5 text-blue-100">
                    <svg class="h-4 w-4 text-emerald-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Flexible plans for single stores &amp; multi-branch chains
                </div>
                <div class="flex items-center gap-2.5 text-blue-100">
                    <svg class="h-4 w-4 text-emerald-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    dytech98@gmail.com
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-8 shadow-[0_2px_14px_rgba(15,23,42,0.04)]">
            <h3 class="font-display text-lg font-bold text-slate-900">Request a Free Demo or Custom Quote</h3>
            <p class="text-xs text-slate-500 mt-1 mb-5">Fill out the form below and our team will get back to you promptly.</p>

            <div id="inquiry-alert" class="hidden mb-4 rounded-xl px-4 py-3 text-xs font-medium"></div>

            <form id="public-inquiry-form" method="POST" action="{{ route('public.inquiry') }}" class="space-y-4 text-sm sm:text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Your Name *</label>
                        <input type="text" name="name" required placeholder="Juan Dela Cruz"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Business / Organization</label>
                        <input type="text" name="company" placeholder="e.g. JM Convenience Store"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Email or Mobile Number *</label>
                        <input type="text" name="contact" required placeholder="you@business.com / 0917..."
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Interested Solution *</label>
                        <select name="interest" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none">
                            <option value="AnMari POS (Retail / SaaS POS)">AnMari POS (Retail / SaaS POS)</option>
                            <option value="Custom Web / Cloud SaaS">Custom Web / Cloud SaaS</option>
                            <option value="Windows Desktop (.EXE) App">Windows Desktop (.EXE) App</option>
                            <option value="Android Mobile (.APK) App">Android Mobile (.APK) App</option>
                            <option value="School / Institution System">School / Institution System</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Tell us about your needs *</label>
                    <textarea name="message" rows="3" required placeholder="Number of branches/terminals, preferred demo schedule, or project details..."
                              class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 focus:outline-none"></textarea>
                </div>

                <button type="submit" id="btn-submit-inquiry"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-3 text-xs font-semibold text-white shadow-sm shadow-blue-600/20 transition">
                    <span>Send Inquiry</span>
                </button>
            </form>
        </div>
    </section>
</div>

<script>
document.getElementById('public-inquiry-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const btn = document.getElementById('btn-submit-inquiry');
    const alertBox = document.getElementById('inquiry-alert');
    const origHtml = btn.innerHTML;

    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-wait');
    btn.innerHTML = '<svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Sending...</span>';

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        alertBox.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-800', 'bg-rose-50', 'border-rose-200', 'text-rose-800');
        if (res.ok && data.ok) {
            alertBox.className = 'mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800';
            alertBox.textContent = data.message;
            form.reset();
        } else {
            const firstErr = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Unable to send inquiry.');
            alertBox.className = 'mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800';
            alertBox.textContent = firstErr;
        }
    } catch {
        alertBox.className = 'mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800';
        alertBox.textContent = 'Network error. Please try again.';
    } finally {
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-wait');
        btn.innerHTML = origHtml;
    }
});
</script>
@endsection
