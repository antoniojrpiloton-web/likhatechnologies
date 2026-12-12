@extends('layouts.public')

@section('title', 'App Support — Likha Technologies')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="space-y-2">
        <span class="inline-block rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-700">Customer &amp; Technical Support</span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">App Support Center</h1>
        <p class="text-sm text-slate-600">Official technical assistance for <strong>LikhaPOS</strong> (Android, Windows, Web) and all Likha Technologies platforms.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 space-y-2 shadow-xs">
            <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h2 class="font-display text-sm font-bold text-slate-900">Email Support</h2>
            <p class="text-xs text-slate-600">For billing, onboarding, or bug reports.</p>
            <a href="mailto:admin@likhatechnologies.online" class="inline-block text-xs font-semibold text-blue-600 pt-1">admin@likhatechnologies.online</a>
        </div>

        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 space-y-2 shadow-xs">
            <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </div>
            <h2 class="font-display text-sm font-bold text-slate-900">App Updates</h2>
            <p class="text-xs text-slate-600">Download the latest verified .EXE &amp; .APK builds.</p>
            <a href="{{ route('downloads.index') }}" class="inline-block text-xs font-semibold text-blue-600 pt-1">Open Downloads Center &rarr;</a>
        </div>

        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 space-y-2 shadow-xs">
            <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h2 class="font-display text-sm font-bold text-slate-900">Account Deletion</h2>
            <p class="text-xs text-slate-600">Request full account or personal data removal.</p>
            <a href="{{ route('legal.account-deletion') }}" class="inline-block text-xs font-semibold text-rose-600 pt-1">Delete Account Portal &rarr;</a>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xs space-y-4">
        <h2 class="font-display text-base font-bold text-slate-900">Frequently Asked Questions</h2>
        <div class="divide-y divide-slate-100 text-xs sm:text-sm">
            <div class="py-3.5 space-y-1">
                <div class="font-semibold text-slate-900">Does LikhaPOS work without internet?</div>
                <p class="text-slate-600">Yes. Both our Windows Desktop (.exe) and Android Mobile (.apk) apps store your catalog locally in SQLite and automatically sync offline sales when internet returns.</p>
            </div>
            <div class="py-3.5 space-y-1">
                <div class="font-semibold text-slate-900">How do I report an app issue or request a feature?</div>
                <p class="text-slate-600">Send us a message through the <a href="{{ route('home') }}#contact" class="text-blue-600 font-semibold underline">Contact Form</a> or email <a href="mailto:admin@likhatechnologies.online" class="text-blue-600 font-semibold">admin@likhatechnologies.online</a> with your store name and app version.</p>
            </div>
            <div class="py-3.5 space-y-1">
                <div class="font-semibold text-slate-900">How do I delete my account and personal data?</div>
                <p class="text-slate-600">Visit our <a href="{{ route('legal.account-deletion') }}" class="text-blue-600 font-semibold underline">Account &amp; Data Deletion page</a> and submit your registered email address.</p>
            </div>
        </div>
    </div>
</div>
@endsection
