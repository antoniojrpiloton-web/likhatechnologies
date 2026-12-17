<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50 text-slate-900 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Command Center — AnMari Technologies Monitoring')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/likha-logo.png') . '?v=anmari2' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                            mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                        }
                    }
                }
            }
        </script>
    @endif
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        code, pre, .font-mono { font-family: 'JetBrains Mono', ui-monospace, monospace; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-full overflow-x-hidden bg-[#F4F6FA] text-slate-900 selection:bg-blue-100 selection:text-blue-900">
    {{-- Global Top AJAX Progress Bar --}}
    <div id="ajax-progress-bar" class="fixed top-0 left-0 right-0 h-0.5 z-50 pointer-events-none opacity-0 transition-opacity duration-200">
        <div id="ajax-progress-fill" class="h-full bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-600 w-0 transition-all duration-300"></div>
    </div>

    {{-- Toast Notification Stack --}}
    <div id="likha-toast-stack" class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 z-50 flex flex-col gap-2 sm:max-w-sm sm:w-full pointer-events-none"></div>

    {{-- Mobile Sidebar Backdrop --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Crisp White Fixed Sidebar (Off-canvas drawer on < lg, Sticky on lg+) --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 lg:w-64 shrink-0 border-r border-slate-200/80 bg-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen overflow-y-auto shadow-2xl lg:shadow-none">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200/80 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/likha-logo.png') . '?v=anmari2' }}" alt="AnMari Technologies" class="h-8 w-8 rounded-lg border border-slate-200/80 bg-white p-0.5 object-contain shadow-2xs shrink-0">
                    <div class="min-w-0">
                        <div class="font-display text-sm font-bold text-slate-900 leading-tight truncate">AnMari Hub</div>
                        <div class="text-[11px] font-medium text-slate-500 truncate">Overall Monitoring</div>
                    </div>
                </a>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('home') }}" target="_blank" class="text-xs font-medium text-slate-500 hover:text-blue-600 transition">Public &#8599;</a>
                    <button type="button" id="admin-sidebar-close" aria-label="Close menu" class="lg:hidden inline-flex items-center justify-center h-8 w-8 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-[13px]">
                <div class="px-3 pt-1 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Monitoring</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Command Center</span>
                </a>
                <a href="{{ route('admin.systems.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.systems.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                    <span>Company Systems</span>
                </a>
                <a href="{{ route('admin.releases.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.releases.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Releases (.exe / .apk)</span>
                </a>
                <a href="{{ route('admin.sso.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.sso.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    <span>SSO &amp; App Access</span>
                </a>

                <div class="px-3 pt-4 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Operations</div>
                <a href="{{ route('admin.incidents.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.incidents.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Incidents &amp; Crashes</span>
                </a>
                <a href="{{ route('admin.infrastructure.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.infrastructure.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span>Crons, Backups &amp; Alerts</span>
                </a>
                @php $newInqCount = \App\Models\ClientInquiry::where('status', 'new')->count(); @endphp
                <a href="{{ route('admin.inquiries.index') }}"
                   class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.inquiries.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 font-medium' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Client Inquiries</span>
                    </span>
                    @if($newInqCount > 0)
                        <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $newInqCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="p-4 border-t border-slate-200/80 space-y-3 bg-slate-50/60">
                <div class="flex items-center gap-2.5">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="" class="h-8 w-8 rounded-full border border-slate-200 object-cover shrink-0">
                    @else
                        <div class="h-8 w-8 rounded-full bg-blue-100 text-blue-700 font-display font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0 text-xs">
                        <div class="font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-no-ajax="true">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-slate-300 bg-white hover:bg-slate-50 py-1.5 text-xs font-medium text-slate-700 transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 px-3 sm:px-6 lg:px-8 border-b border-slate-200 bg-white/95 backdrop-blur-md flex items-center justify-between gap-2 sm:gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <button type="button"
                            id="admin-sidebar-open"
                            aria-label="Open navigation menu"
                            class="lg:hidden inline-flex items-center justify-center h-9 w-9 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 shrink-0">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="font-display text-sm sm:text-base lg:text-lg font-bold text-slate-900 truncate">@yield('header', 'Overall Monitoring Command Center')</h1>
                    <span class="hidden md:inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 shrink-0">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Live NOC
                    </span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="auto-refresh-btn" onclick="toggleAutoRefresh()"
                            class="hidden md:inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600 transition">
                        <span id="auto-refresh-dot" class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                        <span id="auto-refresh-label">Auto-refresh: Off</span>
                    </button>
                    <form method="POST" action="{{ route('admin.check-all') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 px-3 sm:px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span class="hidden sm:inline">Run All Health Checks</span>
                            <span class="sm:hidden">Check All</span>
                        </button>
                    </form>
                </div>
            </header>

            <main id="admin-main-content" class="flex-1 p-4 sm:p-8 space-y-6 max-w-[1600px] w-full mx-auto">
                @if(session('status'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
    // Mobile Admin Sidebar Off-Canvas Drawer
    (function() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        const openBtn = document.getElementById('admin-sidebar-open');
        const closeBtn = document.getElementById('admin-sidebar-close');
        if (!sidebar || !backdrop) return;

        const setDrawer = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);
        };

        openBtn?.addEventListener('click', () => setDrawer(true));
        closeBtn?.addEventListener('click', () => setDrawer(false));
        backdrop.addEventListener('click', () => setDrawer(false));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) setDrawer(false);
        });
    })();

    const SPINNER_SVG = '<svg class="likha-spinner animate-spin h-3.5 w-3.5 inline-block shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

    window.likhaProgress = {
        start() {
            const bar = document.getElementById('ajax-progress-bar');
            const fill = document.getElementById('ajax-progress-fill');
            if (!bar || !fill) return;
            bar.classList.remove('opacity-0');
            fill.style.width = '35%';
            setTimeout(() => { if (!bar.classList.contains('opacity-0')) fill.style.width = '78%'; }, 200);
        },
        done() {
            const bar = document.getElementById('ajax-progress-bar');
            const fill = document.getElementById('ajax-progress-fill');
            if (!bar || !fill) return;
            fill.style.width = '100%';
            setTimeout(() => {
                bar.classList.add('opacity-0');
                setTimeout(() => { fill.style.width = '0%'; }, 220);
            }, 180);
        }
    };

    window.likhaToast = function(message, type = 'success') {
        const stack = document.getElementById('likha-toast-stack');
        if (!stack) return;
        const el = document.createElement('div');
        const styles = type === 'error'
            ? 'border-rose-200 bg-white text-rose-800 shadow-lg shadow-rose-500/10'
            : 'border-emerald-200 bg-white text-slate-900 shadow-lg shadow-slate-900/10';
        const dot = type === 'error' ? 'bg-rose-500' : 'bg-emerald-500';
        el.className = 'pointer-events-auto rounded-2xl border px-4 py-3 text-xs font-medium flex items-start gap-2.5 transition-all duration-200 ' + styles;
        el.innerHTML = `<span class="mt-1 h-2 w-2 rounded-full shrink-0 ${dot}"></span><span class="flex-1 leading-relaxed"></span>`;
        el.querySelector('span:last-child').textContent = message;
        stack.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(() => el.remove(), 220);
        }, 4200);
    };

    window.likhaSetBtnLoading = function(btn, isLoading, loadingText = null) {
        if (!btn) return;
        if (isLoading) {
            if (!btn.dataset.origHtml) btn.dataset.origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            const label = loadingText || btn.dataset.loadingText || btn.textContent.trim();
            btn.innerHTML = `<span class="inline-flex items-center justify-center gap-1.5">${SPINNER_SVG}<span>${label}</span></span>`;
        } else {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-wait');
            if (btn.dataset.origHtml) {
                btn.innerHTML = btn.dataset.origHtml;
                delete btn.dataset.origHtml;
            }
        }
    };

    window.likhaSoftRefresh = async function() {
        try {
            const res = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) return window.location.reload();
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextMain = doc.getElementById('admin-main-content');
            const curMain = document.getElementById('admin-main-content');
            if (nextMain && curMain) {
                curMain.innerHTML = nextMain.innerHTML;
                // Re-execute inline scripts inside refreshed main area (e.g. charts)
                curMain.querySelectorAll('script').forEach(oldScript => {
                    const s = document.createElement('script');
                    s.textContent = oldScript.textContent;
                    oldScript.replaceWith(s);
                });
            }
        } catch {
            window.location.reload();
        }
    };

    // Global AJAX interceptor for all POST/PUT/PATCH/DELETE forms in Admin
    document.addEventListener('submit', async function(e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.noAjax === 'true') return;

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        const submitBtn = e.submitter || form.querySelector('button[type="submit"], button:not([type])');

        // For GET forms, still show loader on button and let custom handlers run if prevented
        if (method === 'GET') {
            if (!e.defaultPrevented && submitBtn) {
                window.likhaSetBtnLoading(submitBtn, true);
                window.likhaProgress.start();
            }
            return;
        }

        e.preventDefault();
        window.likhaSetBtnLoading(submitBtn, true);
        window.likhaProgress.start();

        try {
            const formData = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const contentType = res.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    window.likhaToast(firstErr || data.message || 'Request failed.', 'error');
                } else {
                    window.likhaToast(data.message || 'Action completed.', data.ok === false ? 'error' : 'success');
                    if (data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    if (data.refresh) {
                        await window.likhaSoftRefresh();
                    }
                }
            } else if (res.redirected) {
                window.location.href = res.url;
                return;
            } else {
                await window.likhaSoftRefresh();
            }
        } catch (err) {
            window.likhaToast('Network error: ' + (err?.message || 'Unable to reach server.'), 'error');
        } finally {
            window.likhaSetBtnLoading(submitBtn, false);
            window.likhaProgress.done();
        }
    });

    // Also show inline loader on navigation links marked with data-loader
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[data-loader]');
        if (link && !link.target) {
            window.likhaSetBtnLoading(link, true);
            window.likhaProgress.start();
        }
    });

    let autoRefreshTimer = null;
    function toggleAutoRefresh() {
        const enabled = localStorage.getItem('likha_auto_refresh') === '1';
        localStorage.setItem('likha_auto_refresh', enabled ? '0' : '1');
        applyAutoRefresh();
    }
    function applyAutoRefresh() {
        const enabled = localStorage.getItem('likha_auto_refresh') === '1';
        const dot = document.getElementById('auto-refresh-dot');
        const label = document.getElementById('auto-refresh-label');
        if (!dot || !label) return;
        if (autoRefreshTimer) clearInterval(autoRefreshTimer);
        if (enabled) {
            dot.className = 'h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse';
            label.textContent = 'Auto-refresh: 30s';
            autoRefreshTimer = setInterval(() => window.likhaSoftRefresh(), 30000);
        } else {
            dot.className = 'h-1.5 w-1.5 rounded-full bg-slate-400';
            label.textContent = 'Auto-refresh: Off';
        }
    }
    applyAutoRefresh();
    </script>
</body>
</html>
