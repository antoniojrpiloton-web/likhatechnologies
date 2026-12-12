@extends('layouts.admin')

@section('title', $system->name . ' Live Transactions — Likha Hub')
@section('header', $system->name . ' — Live Transactions Monitor')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.systems.show', $system) }}" class="text-xs font-medium text-slate-500 hover:text-blue-600">&larr; Back to {{ $system->name }}</a>
    <div class="flex items-center gap-2">
        <button type="button" id="btn-refresh-live" onclick="fetchLiveTransactionsAjax(this)" data-loading-text="Refreshing..."
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            <span>Refresh Live Data</span>
        </button>
        <a href="{{ route('admin.systems.sso', $system) }}" target="_blank"
           class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition">
            Open {{ $system->name }} Admin (SSO) &#8599;
        </a>
    </div>
</div>

{{-- Error Banner (dynamically toggled via AJAX) --}}
<div id="live-error-box" class="{{ $feed['ok'] ? 'hidden' : '' }} rounded-2xl border border-amber-200 bg-amber-50 p-5 space-y-2 text-xs text-amber-900">
    <div class="font-display font-bold text-sm">Unable to reach live monitor endpoint</div>
    <p id="live-error-msg">{{ $feed['error'] }}</p>
    <div class="font-mono text-[11px] bg-white/80 border border-amber-200 rounded-lg px-3 py-2 text-slate-700 break-all">
        Endpoint: <span id="live-error-url">{{ $feed['url'] }}</span>
    </div>
    <p class="text-[11px] text-amber-800">
        Make sure <code class="font-semibold">LIKHA_HUB_API_KEY</code> on {{ $system->name }} matches this system's <code class="font-semibold">X-Likha-Key</code>, and verify the Monitor API URL in <a href="{{ route('admin.systems.show', $system) }}" class="underline font-semibold">System Configuration</a>.
    </p>
</div>

<div id="live-data-shell" class="{{ $feed['ok'] ? '' : 'hidden' }} space-y-6">
    @php $sum = $feed['summary'] ?? []; @endphp
    {{-- Royal-Blue Hero Summary --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1D4ED8] via-[#2563EB] to-[#1E40AF] p-6 sm:p-7 text-white shadow-lg shadow-blue-600/20">
        <div class="pointer-events-none absolute -top-16 -right-10 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-20 right-24 h-52 w-52 rounded-full bg-sky-300/15"></div>

        <div class="relative z-10 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-blue-100/90">
                        Live Cross-System Feed &middot; {{ $system->name }}
                    </div>
                    <div class="font-display text-3xl sm:text-4xl font-extrabold mt-1 tabular-nums">
                        &#8369;<span id="kpi-today-revenue">{{ number_format((float) ($sum['today_revenue'] ?? 0), 2) }}</span>
                        <span class="text-sm sm:text-base font-semibold text-blue-200">Today's Revenue</span>
                    </div>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 backdrop-blur-md px-3.5 py-1.5 text-xs font-semibold w-fit">
                    <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                    Connected &middot; <span id="kpi-fetched-at">{{ $feed['fetched_at'] ?? now()->toTimeString() }}</span>
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 rounded-2xl bg-white/12 border border-white/20 backdrop-blur-md tabular-nums">
                <div class="px-4 py-3 text-center">
                    <div class="text-[11px] text-blue-100/85">Today's Txns</div>
                    <div id="kpi-today-txns" class="font-display text-lg font-bold mt-0.5">{{ number_format((int) ($sum['today_transactions'] ?? 0)) }}</div>
                </div>
                <div class="px-4 py-3 text-center">
                    <div class="text-[11px] text-blue-100/85">Total Tenants</div>
                    <div id="kpi-active-tenants" class="font-display text-lg font-bold mt-0.5">{{ number_format((int) ($sum['active_tenants'] ?? 0)) }}</div>
                </div>
                <div class="px-4 py-3 text-center">
                    <div class="text-[11px] text-blue-100/85">Total Users</div>
                    <div id="kpi-total-users" class="font-display text-lg font-bold mt-0.5">{{ number_format((int) ($sum['total_users'] ?? 0)) }}</div>
                </div>
                <div class="px-4 py-3 text-center">
                    <div class="text-[11px] text-blue-100/85">30-Day Volume</div>
                    <div class="font-display text-lg font-bold text-amber-200 mt-0.5">&#8369;<span id="kpi-revenue-30d">{{ number_format((float) ($sum['revenue_30d'] ?? 0), 0) }}</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- AJAX Filter Form --}}
    <form id="live-tx-filter-form" data-no-ajax="true" onsubmit="event.preventDefault(); fetchLiveTransactionsAjax(document.getElementById('btn-filter-live'));"
          class="rounded-2xl border border-slate-200/80 bg-white p-4 flex flex-wrap items-end gap-3 text-xs shadow-[0_2px_10px_rgba(15,23,42,0.03)]">
        <div class="flex-1 min-w-[180px]">
            <label class="block font-semibold text-slate-600 mb-1">Search Invoice / Code / Cashier</label>
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="e.g. INV-001 or Juan"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
        </div>
        @if(!empty($feed['tenants']))
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Tenant / Store</label>
                <select name="tenant_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    <option value="">All Tenants</option>
                    @foreach($feed['tenants'] as $ten)
                        <option value="{{ $ten['id'] }}" @selected((string) $filters['tenant_id'] === (string) $ten['id'])>{{ $ten['name'] }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div>
            <label class="block font-semibold text-slate-600 mb-1">From</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
        </div>
        <div>
            <label class="block font-semibold text-slate-600 mb-1">To</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
        </div>
        <button type="submit" id="btn-filter-live" data-loading-text="Filtering..."
                class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 font-semibold text-white transition">
            Filter
        </button>
    </form>

    {{-- Transactions Table with Loading Overlay --}}
    <section class="relative rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
        <div id="live-table-overlay" class="hidden absolute inset-0 z-10 bg-white/70 backdrop-blur-[1px] flex items-center justify-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white px-4 py-2 text-xs font-semibold text-blue-700 shadow-sm">
                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Loading live transactions...
            </div>
        </div>

        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-display text-sm font-bold text-slate-900">Recent Transactions (<span id="live-tx-count">{{ count($feed['transactions']) }}</span>)</h2>
            <span class="text-[11px] text-slate-500">Live AJAX feed via X-Likha-Key</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs tabular-nums">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Date / Time</th>
                        <th class="px-4 py-3 font-semibold">Reference / Invoice</th>
                        <th class="px-4 py-3 font-semibold">Tenant / Store</th>
                        <th class="px-4 py-3 font-semibold">Cashier / User</th>
                        <th class="px-4 py-3 font-semibold">Payment</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Total Amount</th>
                    </tr>
                </thead>
                <tbody id="live-tx-tbody" class="divide-y divide-slate-100">
                    @forelse($feed['transactions'] as $tx)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-5 py-3 text-slate-600 whitespace-nowrap">{{ $tx['date'] ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $tx['reference'] ?? '—' }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $tx['tenant'] ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $tx['cashier'] ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">{{ strtoupper((string) ($tx['payment_method'] ?? 'CASH')) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @php $st = strtolower((string) ($tx['status'] ?? 'completed')); @endphp
                                <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase
                                    {{ in_array($st, ['completed', 'paid', 'success']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : (in_array($st, ['void', 'cancelled', 'failed']) ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                                    {{ $st }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right font-mono font-bold text-slate-900">&#8369;{{ number_format((float) ($tx['amount'] ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">No transactions matched your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

async function fetchLiveTransactionsAjax(triggerBtn) {
    const form = document.getElementById('live-tx-filter-form');
    const overlay = document.getElementById('live-table-overlay');
    const params = new URLSearchParams(new FormData(form));
    const url = "{{ route('admin.systems.live-transactions', $system) }}" + (params.toString() ? '?' + params.toString() : '');

    window.likhaSetBtnLoading(triggerBtn, true);
    window.likhaProgress.start();
    if (overlay) overlay.classList.remove('hidden');

    try {
        const res = await fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const feed = await res.json();

        const errBox = document.getElementById('live-error-box');
        const shell = document.getElementById('live-data-shell');

        if (!feed.ok) {
            errBox.classList.remove('hidden');
            shell.classList.add('hidden');
            document.getElementById('live-error-msg').textContent = feed.error || 'Unable to fetch live data.';
            document.getElementById('live-error-url').textContent = feed.url || '';
            window.likhaToast(feed.error || 'Failed to refresh live data.', 'error');
            return;
        }

        errBox.classList.add('hidden');
        shell.classList.remove('hidden');

        const s = feed.summary || {};
        document.getElementById('kpi-today-revenue').textContent = Number(s.today_revenue || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('kpi-today-txns').textContent = Number(s.today_transactions || 0).toLocaleString('en-US');
        document.getElementById('kpi-active-tenants').textContent = Number(s.active_tenants || 0).toLocaleString('en-US');
        document.getElementById('kpi-total-users').textContent = Number(s.total_users || 0).toLocaleString('en-US');
        document.getElementById('kpi-revenue-30d').textContent = Math.round(Number(s.revenue_30d || 0)).toLocaleString('en-US');
        document.getElementById('kpi-fetched-at').textContent = feed.fetched_at || new Date().toLocaleTimeString();

        const txs = Array.isArray(feed.transactions) ? feed.transactions : [];
        document.getElementById('live-tx-count').textContent = txs.length;

        const tbody = document.getElementById('live-tx-tbody');
        if (txs.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">No transactions matched your filter.</td></tr>';
        } else {
            tbody.innerHTML = txs.map(tx => {
                const st = String(tx.status || 'completed').toLowerCase();
                const badgeCls = ['completed','paid','success'].includes(st)
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                    : (['void','cancelled','failed'].includes(st) ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200');
                const amt = Number(tx.amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                return `<tr class="hover:bg-blue-50/30 transition">
                    <td class="px-5 py-3 text-slate-600 whitespace-nowrap">${escapeHtml(tx.date || '—')}</td>
                    <td class="px-4 py-3 font-mono font-semibold text-slate-900">${escapeHtml(tx.reference || '—')}</td>
                    <td class="px-4 py-3 font-medium text-slate-800">${escapeHtml(tx.tenant || '—')}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(tx.cashier || '—')}</td>
                    <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">${escapeHtml(String(tx.payment_method || 'CASH').toUpperCase())}</span></td>
                    <td class="px-4 py-3"><span class="rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase ${badgeCls}">${escapeHtml(st)}</span></td>
                    <td class="px-5 py-3 text-right font-mono font-bold text-slate-900">&#8369;${amt}</td>
                </tr>`;
            }).join('');
        }

        window.history.replaceState({}, '', url);
        window.likhaToast(`Loaded ${txs.length} live transaction(s).`, 'success');
    } catch (err) {
        window.likhaToast('Network error while fetching live transactions.', 'error');
    } finally {
        window.likhaSetBtnLoading(triggerBtn, false);
        window.likhaProgress.done();
        if (overlay) overlay.classList.add('hidden');
    }
}
</script>
@endsection
