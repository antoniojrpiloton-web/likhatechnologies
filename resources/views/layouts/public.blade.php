<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth bg-[#F4F6FA] text-slate-900 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AnMari Technologies — Enterprise Software, Cloud SaaS & Mobile Solutions')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/likha-logo.png') . '?v=anmari2' }}">
    <meta name="description" content="AnMari Technologies builds reliable cloud SaaS platforms, Windows desktop software (.exe), and offline-first Android mobile apps (.apk) for Philippine businesses and institutions.">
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
</head>
<body class="min-h-full flex flex-col overflow-x-hidden bg-[#F4F6FA] text-slate-900 selection:bg-blue-100 selection:text-blue-900">
    {{-- Executive Sticky Navbar (Public Login Hidden) --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0 min-w-0">
                <img src="{{ asset('images/likha-logo.png') . '?v=anmari2' }}" alt="AnMari Technologies" class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl border border-slate-200/80 bg-white p-0.5 object-contain shadow-2xs shrink-0">
                <div class="min-w-0">
                    <div class="font-display text-sm sm:text-[15px] font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition truncate">AnMari Technologies</div>
                    <div class="text-[10.5px] sm:text-[11px] font-medium text-slate-500 truncate">Software &amp; Cloud Systems</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-[13px] font-medium text-slate-600">
                <a href="{{ route('home') }}#solutions" class="px-3 py-1.5 rounded-lg hover:bg-slate-100/80 hover:text-slate-900 transition">Solutions</a>
                <a href="{{ route('home') }}#systems" class="px-3 py-1.5 rounded-lg hover:bg-slate-100/80 hover:text-slate-900 transition">Our Systems</a>
                <a href="{{ route('home') }}#process" class="px-3 py-1.5 rounded-lg hover:bg-slate-100/80 hover:text-slate-900 transition">How It Works</a>
                <a href="{{ route('downloads.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('downloads.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                    Downloads
                </a>
                <a href="{{ route('home') }}#contact" class="px-3 py-1.5 rounded-lg hover:bg-slate-100/80 hover:text-slate-900 transition">Contact</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs font-semibold text-white shadow-xs transition">
                        Command Center
                    </a>
                @else
                    <a href="{{ route('home') }}#contact" class="hidden sm:inline-flex items-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white shadow-xs shadow-blue-600/20 transition">
                        Request a Demo
                    </a>
                @endauth

                {{-- Mobile Hamburger Toggle --}}
                <button type="button"
                        id="public-mobile-menu-btn"
                        aria-label="Toggle navigation menu"
                        aria-expanded="false"
                        aria-controls="public-mobile-drawer"
                        class="md:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 active:scale-95 transition">
                    <svg id="public-menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="public-menu-icon-close" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Responsive Mobile Navigation Drawer --}}
        <div id="public-mobile-drawer" class="hidden md:hidden border-t border-slate-200/80 bg-white shadow-lg">
            <nav class="mx-auto max-w-7xl px-4 py-4 space-y-1 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}#solutions" class="public-mobile-link flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition">
                    <span>Solutions</span>
                    <span class="text-slate-400 text-xs">&rarr;</span>
                </a>
                <a href="{{ route('home') }}#systems" class="public-mobile-link flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition">
                    <span>Our Systems</span>
                    <span class="text-slate-400 text-xs">&rarr;</span>
                </a>
                <a href="{{ route('home') }}#process" class="public-mobile-link flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition">
                    <span>How It Works</span>
                    <span class="text-slate-400 text-xs">&rarr;</span>
                </a>
                <a href="{{ route('downloads.index') }}" class="public-mobile-link flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('downloads.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'hover:bg-slate-50 hover:text-blue-600' }}">
                    <span>Official Downloads (.exe / .apk)</span>
                    <span class="text-slate-400 text-xs">&rarr;</span>
                </a>
                <a href="{{ route('home') }}#contact" class="public-mobile-link flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition">
                    <span>Contact</span>
                    <span class="text-slate-400 text-xs">&rarr;</span>
                </a>
                <div class="pt-3 mt-2 border-t border-slate-100">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="public-mobile-link w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs font-semibold text-white shadow-xs transition">
                            Open Command Center
                        </a>
                    @else
                        <a href="{{ route('home') }}#contact" class="public-mobile-link w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white shadow-xs shadow-blue-600/20 transition">
                            Request a Free Demo
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    {{-- Corporate 4-Column Footer (No Public Admin Login Link) --}}
    <footer class="border-t border-slate-200 bg-white mt-14 sm:mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-8 sm:pb-10 border-b border-slate-100">
                <div class="sm:col-span-2 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/likha-logo.png') . '?v=anmari2' }}" alt="AnMari Technologies" class="h-9 w-9 rounded-lg border border-slate-200/80 bg-white p-0.5 object-contain">
                        <div class="min-w-0">
                            <div class="font-display text-base font-extrabold text-slate-900 leading-tight">AnMari Technologies</div>
                            <div class="text-[11px] font-medium text-slate-500">Software &amp; Cloud Systems</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-md">
                        Engineering dependable cloud SaaS platforms, Windows desktop applications, and offline-ready Android mobile apps tailored for Philippine businesses, retail chains, and institutions.
                    </p>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="font-display font-bold text-slate-900">Company</div>
                    <ul class="space-y-2 text-slate-500">
                        <li><a href="{{ route('home') }}#solutions" class="hover:text-blue-600 transition">Software Solutions</a></li>
                        <li><a href="{{ route('home') }}#systems" class="hover:text-blue-600 transition">Flagship Systems</a></li>
                        <li><a href="{{ route('home') }}#process" class="hover:text-blue-600 transition">How We Deliver</a></li>
                        <li><a href="{{ route('home') }}#contact" class="hover:text-blue-600 transition">Book a Free Demo</a></li>
                    </ul>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="font-display font-bold text-slate-900">Resources &amp; Legal</div>
                    <ul class="space-y-2 text-slate-500">
                        <li><a href="{{ route('downloads.index') }}" class="hover:text-blue-600 transition">Official Downloads (.exe / .apk)</a></li>
                        <li><a href="{{ route('legal.privacy') }}" class="hover:text-blue-600 transition">Privacy Policy</a></li>
                        <li><a href="{{ route('legal.account-deletion') }}" class="hover:text-blue-600 transition">Account &amp; Data Deletion</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="hover:text-blue-600 transition">Terms of Service</a></li>
                        <li><a href="{{ route('legal.support') }}" class="hover:text-blue-600 transition">App Support</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left text-xs text-slate-500">
                <div>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">AnMari Technologies</span> (likhatechnologies.online). All rights reserved.</div>
                <div>Engineered in the Philippines &middot; Built for reliability and scale.</div>
            </div>
        </div>
    </footer>

    <script>
    (function() {
        const btn = document.getElementById('public-mobile-menu-btn');
        const drawer = document.getElementById('public-mobile-drawer');
        const iconOpen = document.getElementById('public-menu-icon-open');
        const iconClose = document.getElementById('public-menu-icon-close');
        if (!btn || !drawer) return;

        const setOpen = (open) => {
            drawer.classList.toggle('hidden', !open);
            iconOpen?.classList.toggle('hidden', open);
            iconClose?.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        btn.addEventListener('click', () => setOpen(drawer.classList.contains('hidden')));
        drawer.querySelectorAll('.public-mobile-link').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !drawer.classList.contains('hidden')) setOpen(false);
        });
    })();
    </script>
</body>
</html>
