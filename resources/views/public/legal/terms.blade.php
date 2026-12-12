@extends('layouts.public')

@section('title', 'Terms of Service — Likha Technologies')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="space-y-2">
        <span class="inline-block rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-semibold text-blue-700">Legal</span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Terms of Service</h1>
        <p class="text-xs text-slate-500">Effective Date: {{ date('F d, Y') }} &middot; Likha Technologies</p>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-10 shadow-xs space-y-6 text-sm text-slate-700 leading-relaxed">
        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">1. Acceptance of Terms</h2>
            <p>By accessing or using any software, cloud platform, Windows application, or Android application published by <strong>Likha Technologies</strong> (including LikhaPOS), you agree to be bound by these Terms of Service and our <a href="{{ route('legal.privacy') }}" class="text-blue-600 font-semibold underline">Privacy Policy</a>.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">2. Account Responsibility</h2>
            <p>You are responsible for maintaining the confidentiality of your login credentials, managing role permissions for your staff/cashiers, and ensuring the accuracy of all store, pricing, and tax data entered into the platform.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">3. Subscriptions &amp; Availability</h2>
            <p>Paid SaaS plans renew according to your chosen billing cycle. We strive for high availability and monitor all systems continuously, though occasional scheduled maintenance or upstream outages may occur. Offline-first desktop and mobile apps are provided to keep counter operations running during internet interruptions.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">4. Data Ownership</h2>
            <p>You retain full ownership of the business and transaction data you enter into Likha Technologies platforms. You may export your reports or request <a href="{{ route('legal.account-deletion') }}" class="text-blue-600 font-semibold underline">account and data deletion</a> at any time.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">5. Contact</h2>
            <p>Questions regarding these terms may be sent to <a href="mailto:admin@likhatechnologies.online" class="text-blue-600 font-semibold">admin@likhatechnologies.online</a>.</p>
        </section>
    </div>
</div>
@endsection
