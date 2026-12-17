@extends('layouts.public')

@section('title', 'Admin Login — AnMari Technologies Monitoring Hub')

@section('content')
<div class="mx-auto max-w-md px-4 py-14 sm:py-20">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm space-y-6">
        <div class="text-center space-y-1.5">
            <img src="{{ asset('images/likha-logo.png') . '?v=anmari2' }}" alt="AnMari Technologies" class="mx-auto h-14 w-14 rounded-2xl border border-slate-200 bg-white p-1 object-contain shadow-sm">
            <h1 class="font-display text-xl font-bold text-slate-900 pt-2">Monitoring Command Center</h1>
            <p class="text-xs text-slate-500">Sign in to manage all AnMari Technologies systems, telemetry, alerts, and releases.</p>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if(!empty($googleEnabled))
            <a href="{{ route('auth.google.redirect') }}"
               class="w-full inline-flex items-center justify-center gap-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-800 shadow-xs transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                </svg>
                Continue with Google
            </a>

            <div class="relative flex items-center justify-center">
                <div class="w-full border-t border-slate-200"></div>
                <span class="bg-white px-3 text-[11px] font-medium uppercase tracking-wider text-slate-400">or email</span>
                <div class="w-full border-t border-slate-200"></div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                Keep me signed in
            </label>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-sm font-semibold text-white shadow-xs transition">
                Sign In to Command Center
            </button>
        </form>
    </div>
</div>
@endsection
