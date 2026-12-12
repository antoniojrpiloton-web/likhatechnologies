@extends('layouts.public')

@section('title', 'Privacy Policy — Likha Technologies')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="space-y-2">
        <span class="inline-block rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-semibold text-blue-700">Legal &amp; Compliance</span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Privacy Policy</h1>
        <p class="text-xs text-slate-500">Effective Date: {{ date('F d, Y') }} &middot; Applies to Likha Technologies web platforms, LikhaPOS (Android &amp; Windows), and related applications.</p>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-10 shadow-xs space-y-7 text-sm text-slate-700 leading-relaxed">
        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">1. Who We Are</h2>
            <p><strong>Likha Technologies</strong> (<span class="font-mono text-xs">likhatechnologies.online</span>) develops and operates cloud SaaS platforms, Windows desktop software, and Android mobile applications including <strong>LikhaPOS</strong> (<span class="font-mono text-xs">online.likhatechnologies.pos</span>). We respect your privacy and protect all personal and business data in accordance with the Philippine Data Privacy Act of 2012 (Republic Act No. 10173) and Google Play Developer Policies.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">2. Information We Collect</h2>
            <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                <li><strong>Account &amp; Profile Data:</strong> Name, email address, role, and optional Google Sign-In identifier &amp; profile photo when authenticating.</li>
                <li><strong>Business &amp; Operational Data:</strong> Store details, product catalog, inventory counts, sales transactions, customer credit (Suki/Utang) records, and shift cash summaries entered by authorized store users.</li>
                <li><strong>Device &amp; Diagnostics Data:</strong> App version, OS version, crash logs, and IP address strictly for security, sync reliability, and troubleshooting.</li>
                <li><strong>Optional Device Permissions:</strong>
                    <ul class="list-disc list-inside ml-5 mt-1 space-y-1">
                        <li><em>Camera:</em> Used only when scanning product barcodes/QR codes or capturing product photos.</li>
                        <li><em>Biometrics (Fingerprint / Face):</em> Handled locally by the Android OS for optional app lock; Likha Technologies never collects or stores biometric templates.</li>
                        <li><em>Local Storage / SQLite:</em> Used to cache catalog items and queue offline sales until synced to the cloud.</li>
                    </ul>
                </li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">3. How We Use Information</h2>
            <p>We use collected information solely to authenticate users, process and sync store operations across Web, Windows, and Android devices, generate business and BIR-ready reports, provide technical support, and maintain platform security. <strong>We do not sell, rent, or trade your personal or store data to third parties or advertisers.</strong></p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">4. Data Security &amp; Encryption</h2>
            <p>All data transmitted between our mobile/desktop apps and servers is encrypted in transit using HTTPS/TLS. Passwords are stored using strong one-way cryptographic hashing, and API tokens are stored in encrypted device storage.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">5. Data Retention &amp; Account Deletion</h2>
            <p>We retain your account and business data while your account is active or as required by applicable tax and accounting regulations. You may request deletion of your account and personal data at any time through our dedicated <a href="{{ route('legal.account-deletion') }}" class="text-blue-600 hover:text-blue-700 font-semibold underline">Account &amp; Data Deletion page</a>.</p>
        </section>

        <section class="space-y-2">
            <h2 class="font-display text-lg font-bold text-slate-900">6. Contact Us</h2>
            <p>For privacy inquiries or Data Privacy Officer requests, email us at <a href="mailto:admin@likhatechnologies.online" class="text-blue-600 font-semibold">admin@likhatechnologies.online</a> or visit our <a href="{{ route('legal.support') }}" class="text-blue-600 font-semibold underline">App Support page</a>.</p>
        </section>
    </div>
</div>
@endsection
