@extends('layouts.public')

@section('title', 'Account & Data Deletion — Likha Technologies & LikhaPOS')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="space-y-2">
        <span class="inline-block rounded-full bg-rose-50 border border-rose-200 px-3 py-1 text-xs font-semibold text-rose-700">Google Play Data Safety Compliance</span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Account &amp; Data Deletion</h1>
        <p class="text-sm text-slate-600">Official account and personal data deletion portal for <strong>LikhaPOS</strong> (<span class="font-mono text-xs">online.likhatechnologies.pos</span>) and all <strong>Likha Technologies</strong> applications.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Policy Details --}}
        <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-7 shadow-xs space-y-6 text-xs sm:text-sm text-slate-700 leading-relaxed">
            <section class="space-y-2">
                <h2 class="font-display text-base font-bold text-slate-900">How to Request Deletion</h2>
                <ol class="list-decimal list-inside space-y-1.5 text-slate-600">
                    <li>Submit the deletion request form on this page using your registered email address (works even if you already uninstalled the app).</li>
                    <li>Our support team sends a verification confirmation to your registered email to prevent unauthorized deletion.</li>
                    <li>Once confirmed, your account and eligible data are permanently deleted within <strong>7 business days</strong> (maximum 30 days).</li>
                </ol>
            </section>

            <section class="space-y-2">
                <h2 class="font-display text-base font-bold text-slate-900">Data Permanently Deleted</h2>
                <ul class="list-disc list-inside space-y-1 text-slate-600">
                    <li>User profile (name, email address, phone number, profile avatar)</li>
                    <li>Authentication credentials, Google Sign-In link, and active device tokens/sessions</li>
                    <li>Personal preferences and non-financial app activity logs</li>
                    <li>For store owners closing an entire tenant: product catalog, customer directory, and store media</li>
                </ul>
            </section>

            <section class="space-y-2">
                <h2 class="font-display text-base font-bold text-slate-900">Data Retained for Legal Compliance</h2>
                <p class="text-slate-600">Where required by Philippine tax and accounting regulations (e.g., BIR sales/invoice recordkeeping for commercial POS tenants), anonymized or statutory transaction ledger records may be retained for the legally mandated retention period before permanent purge. Security audit logs are purged after 90 days.</p>
            </section>

            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 text-xs text-slate-600">
                Prefer email? Send a request from your registered email to <a href="mailto:admin@likhatechnologies.online?subject=Account%20Deletion%20Request" class="font-semibold text-blue-600">admin@likhatechnologies.online</a> with subject <strong>Account Deletion Request</strong>.
            </div>
        </div>

        {{-- Live AJAX Deletion Request Form --}}
        <div class="lg:col-span-6 rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-7 shadow-xs space-y-5">
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Submit Account Deletion Request</h2>
                <p class="text-xs text-slate-500 mt-1">Request full account deletion or partial personal data removal.</p>
            </div>

            <div id="del-alert" class="hidden rounded-xl px-4 py-3 text-xs font-medium"></div>

            @if(session('deletion_sent'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                    {{ session('deletion_sent') }}
                </div>
            @endif

            <form id="account-deletion-form" method="POST" action="{{ route('legal.account-deletion.submit') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Application *</label>
                    <select name="app_name" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900">
                        <option value="LikhaPOS (Android / Windows / Web)">LikhaPOS (Android / Windows / Web)</option>
                        <option value="Likha Technologies Web Portal">Likha Technologies Web Portal</option>
                        <option value="Other Likha Technologies App">Other Likha Technologies App</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Registered Account Email *</label>
                    <input type="email" name="email" required placeholder="your.account@email.com"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Store / Organization Name (optional)</label>
                    <input type="text" name="store_or_org" placeholder="e.g. JM Convenience Store"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Deletion Scope *</label>
                    <select name="deletion_scope" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900">
                        <option value="full_account">Delete my entire account &amp; personal data</option>
                        <option value="partial_data">Delete specific personal data only (keep account active)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Additional Details (optional)</label>
                    <textarea name="reason" rows="3" placeholder="Specify any particular data or reason..."
                              class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none"></textarea>
                </div>

                <button type="submit" id="btn-submit-deletion"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-700 px-5 py-3 text-xs font-semibold text-white shadow-xs transition">
                    <span>Submit Deletion Request</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('account-deletion-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const btn = document.getElementById('btn-submit-deletion');
    const alertBox = document.getElementById('del-alert');
    const orig = btn.innerHTML;

    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-wait');
    btn.innerHTML = '<svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Submitting...</span>';

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (res.ok && data.ok) {
            alertBox.className = 'rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800';
            alertBox.textContent = data.message;
            form.reset();
        } else {
            const firstErr = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Unable to submit request.');
            alertBox.className = 'rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800';
            alertBox.textContent = firstErr;
        }
    } catch {
        alertBox.className = 'rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800';
        alertBox.textContent = 'Network error. Please try again.';
    } finally {
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-wait');
        btn.innerHTML = orig;
    }
});
</script>
@endsection
