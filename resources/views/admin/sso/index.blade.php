@extends('layouts.admin')

@section('title', 'SSO & App Access — AnMari Hub')
@section('header', 'AnMari SSO & App Access Control')

@section('content')
    {{-- KPI Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">POS Stores</div>
            <div class="mt-1.5 flex items-baseline justify-between">
                <div class="font-display text-2xl font-extrabold text-slate-900">{{ number_format($stats['stores_total']) }}</div>
                @if($posConnected)
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Live DB
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Offline</span>
                @endif
            </div>
            <div class="mt-1 text-[11px] text-slate-500">From <code class="text-[10px] text-slate-600">pos_tenants</code></div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-blue-600">AnMari POS Active</div>
            <div class="mt-1.5 font-display text-2xl font-extrabold text-slate-900">{{ number_format($stats['stores_pos']) }}</div>
            <div class="mt-1 text-[11px] text-slate-500">Stores with <code class="text-[10px]">retail_pos</code> ON</div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">AnMari Resto Active</div>
            <div class="mt-1.5 font-display text-2xl font-extrabold text-slate-900">{{ number_format($stats['stores_resto']) }}</div>
            <div class="mt-1 text-[11px] text-slate-500">Stores with <code class="text-[10px]">resto_cafe</code> ON</div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Central SSO Accounts</div>
            <div class="mt-1.5 flex items-baseline gap-2">
                <div class="font-display text-2xl font-extrabold text-slate-900">{{ number_format($stats['identities_total']) }}</div>
                @if($stats['identities_suspended'] > 0)
                    <span class="rounded-full bg-rose-50 border border-rose-200 px-2 py-0.5 text-[10px] font-semibold text-rose-700">
                        {{ $stats['identities_suspended'] }} suspended
                    </span>
                @endif
            </div>
            <div class="mt-1 text-[11px] text-slate-500">Universal AnMari ID logins</div>
        </div>
    </div>

    {{-- Tabs & Search Toolbar --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="inline-flex rounded-xl bg-slate-100 p-1 self-start">
            <a href="{{ route('admin.sso.index', array_filter(['tab' => 'stores', 'q' => $search])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $tab === 'stores' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                Store App Access ({{ $stats['stores_total'] }})
            </a>
            <a href="{{ route('admin.sso.index', array_filter(['tab' => 'identities', 'q' => $search])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $tab === 'identities' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                Central SSO Accounts ({{ $stats['identities_total'] }})
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.sso.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Search store, name, email, phone..."
                       class="w-60 sm:w-72 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none">
                <button type="submit" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition">
                    Search
                </button>
                @if($search !== '')
                    <a href="{{ route('admin.sso.index', ['tab' => $tab]) }}" class="text-xs font-medium text-slate-500 hover:text-slate-800 px-1">
                        Clear
                    </a>
                @endif
            </form>

            @if($tab === 'identities')
                <button type="button"
                        onclick="document.getElementById('new-sso-identity-panel').classList.toggle('hidden')"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>New SSO Account</span>
                </button>
            @endif
        </div>
    </div>

    @if($tab === 'stores')
        {{-- TAB 1: LIVE POS STORES APP ACCESS --}}
        @if(!$posConnected)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-xs text-amber-900 space-y-1">
                <div class="font-semibold">POS Subsystem DB (<code class="font-mono">pos_subsystem</code>) is not connected.</div>
                <p>Check <code class="font-mono">POS_DB_DATABASE</code> / <code class="font-mono">POS_DB_HOST</code> in <code class="font-mono">.env</code> (default: <code class="font-mono">likha_pos</code>).</p>
                @if($posError)
                    <p class="font-mono text-[11px] text-amber-800/90 mt-1">{{ $posError }}</p>
                @endif
            </div>
        @else
            <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2 bg-slate-50/50">
                    <div>
                        <h2 class="font-display text-sm font-bold text-slate-900">Store App Entitlements</h2>
                        <p class="text-[11px] text-slate-500">Toggle which AnMari apps each store has availed. Changes take effect immediately in both AnMari POS and AnMari Resto.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">
                        Strict Opt-In for AnMari Resto
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-xs">
                        <thead class="bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Store / Tenant</th>
                                <th class="px-4 py-3">Owner &amp; Contact</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-center">AnMari POS</th>
                                <th class="px-4 py-3 text-center">AnMari Resto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($stores as $store)
                                @php
                                    $rMap = $storeRules->get($store->id, collect());
                                    $posRule = $rMap->get('retail_pos');
                                    $restoRule = $rMap->get('resto_cafe');
                                    $posEnabled = $posRule ? (bool) $posRule->is_enabled : true;
                                    $restoEnabled = $restoRule ? (bool) $restoRule->is_enabled : false;
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-900">{{ $store->business_name ?: 'Unnamed Store' }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">
                                            ID #{{ $store->id }}
                                            @if(!empty($store->business_code))
                                                &middot; {{ $store->business_code }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-slate-800">{{ $store->owner_name ?: '—' }}</div>
                                        <div class="text-[11px] text-slate-500">
                                            {{ $store->email ?: 'No email' }}
                                            @if(!empty($store->phone))
                                                &middot; {{ $store->phone }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @php $isActive = strtolower((string) ($store->status ?? '')) === 'active'; @endphp
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                            {{ ucfirst((string) ($store->status ?? 'unknown')) }}
                                        </span>
                                    </td>

                                    {{-- AnMari POS Toggle --}}
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.sso.stores.toggle-app', $store->id) }}" class="inline-block">
                                            @csrf
                                            <input type="hidden" name="app_key" value="retail_pos">
                                            <input type="hidden" name="is_enabled" value="{{ $posEnabled ? 0 : 1 }}">
                                            <button type="submit"
                                                    data-loading-text="Saving..."
                                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold border transition {{ $posEnabled ? 'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-100' : 'bg-slate-100 border-slate-200 text-slate-500 hover:bg-slate-200' }}">
                                                <span class="h-2 w-2 rounded-full {{ $posEnabled ? 'bg-blue-600' : 'bg-slate-400' }}"></span>
                                                <span>{{ $posEnabled ? 'ON · Enabled' : 'OFF · Locked' }}</span>
                                            </button>
                                        </form>
                                    </td>

                                    {{-- AnMari Resto Toggle --}}
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.sso.stores.toggle-app', $store->id) }}" class="inline-block">
                                            @csrf
                                            <input type="hidden" name="app_key" value="resto_cafe">
                                            <input type="hidden" name="is_enabled" value="{{ $restoEnabled ? 0 : 1 }}">
                                            <button type="submit"
                                                    data-loading-text="Saving..."
                                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold border transition {{ $restoEnabled ? 'bg-amber-50 border-amber-300 text-amber-800 hover:bg-amber-100' : 'bg-slate-100 border-slate-200 text-slate-500 hover:bg-slate-200' }}">
                                                <span class="h-2 w-2 rounded-full {{ $restoEnabled ? 'bg-amber-600' : 'bg-slate-400' }}"></span>
                                                <span>{{ $restoEnabled ? 'ON · Availed' : 'OFF · Not Availed' }}</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                        No stores found{{ $search !== '' ? ' matching "' . $search . '"' : '' }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        {{-- TAB 2: CENTRAL ANMARI SSO IDENTITIES --}}
        <div id="new-sso-identity-panel" class="hidden rounded-2xl border border-blue-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-display text-sm font-bold text-slate-900">Create Central AnMari SSO Account</h3>
                    <p class="text-[11px] text-slate-500">Universal client login stored in <code class="font-mono">anmari_sso_identities</code> (separate from Super Admin users).</p>
                </div>
                <button type="button" onclick="document.getElementById('new-sso-identity-panel').classList.add('hidden')" class="text-xs font-medium text-slate-400 hover:text-slate-700">Close</button>
            </div>

            <form method="POST" action="{{ route('admin.sso.identities.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="Juan Dela Cruz" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email Address *</label>
                    <input type="email" name="email" required placeholder="owner@store.com" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Mobile / Phone</label>
                    <input type="text" name="phone" placeholder="09171234567" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Business / Store Name</label>
                    <input type="text" name="business_name" placeholder="JM Convenience & Café" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Linked POS Tenant ID (Optional)</label>
                    <input type="number" name="external_tenant_id" min="1" placeholder="e.g. 1" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">6-Digit Quick PIN (Optional)</label>
                    <input type="text" name="quick_pin" maxlength="6" pattern="\d{6}" placeholder="123456" class="w-full rounded-xl border border-slate-200 px-3 py-2 font-mono focus:border-blue-500 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex flex-col justify-center">
                    <label class="block font-semibold text-slate-700 mb-1.5">Initial Availed Apps</label>
                    <div class="flex flex-wrap items-center gap-4">
                        @foreach($registry as $key => $app)
                            <label class="inline-flex items-center gap-2 cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                                <input type="checkbox" name="apps[]" value="{{ $key }}" {{ $key === 'retail_pos' ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="font-semibold text-slate-800">{{ $app['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="md:col-span-3 flex justify-end pt-2 border-t border-slate-100">
                    <button type="submit" data-loading-text="Creating..." class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-2xs transition">
                        Create SSO Account
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200/80 bg-slate-50/50">
                <h2 class="font-display text-sm font-bold text-slate-900">Central AnMari SSO Identities</h2>
                <p class="text-[11px] text-slate-500">One login across all enabled AnMari apps. Suspending an account immediately revokes active SSO tokens.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/80 text-left text-xs">
                    <thead class="bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Account / Business</th>
                            <th class="px-4 py-3">Status &amp; Last Login</th>
                            <th class="px-4 py-3 text-center">AnMari POS</th>
                            <th class="px-4 py-3 text-center">AnMari Resto</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($identities as $identity)
                            @php
                                $accessByApp = $identity->appAccess->keyBy('app_key');
                                $posEnabled = (bool) optional($accessByApp->get('retail_pos'))->is_enabled;
                                $restoEnabled = (bool) optional($accessByApp->get('resto_cafe'))->is_enabled;
                                $isActive = $identity->status === 'active';
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $identity->name }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $identity->email }}
                                        @if($identity->phone)
                                            &middot; {{ $identity->phone }}
                                        @endif
                                    </div>
                                    @if($identity->business_name || $identity->external_tenant_id)
                                        <div class="mt-0.5 text-[11px] text-slate-400">
                                            {{ $identity->business_name ?: 'No business name' }}
                                            @if($identity->external_tenant_id)
                                                &middot; <span class="font-mono text-slate-500">Tenant #{{ $identity->external_tenant_id }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        {{ ucfirst($identity->status) }}
                                    </span>
                                    <div class="mt-1 text-[11px] text-slate-400">
                                        {{ $identity->last_login_at ? 'Last login ' . $identity->last_login_at->diffForHumans() : 'Never logged in' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 text-center">
                                    <form method="POST" action="{{ route('admin.sso.identities.toggle-app', $identity) }}" class="inline-block">
                                        @csrf
                                        <input type="hidden" name="app_key" value="retail_pos">
                                        <input type="hidden" name="is_enabled" value="{{ $posEnabled ? 0 : 1 }}">
                                        <button type="submit"
                                                data-loading-text="Saving..."
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold border transition {{ $posEnabled ? 'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-100' : 'bg-slate-100 border-slate-200 text-slate-500 hover:bg-slate-200' }}">
                                            <span class="h-2 w-2 rounded-full {{ $posEnabled ? 'bg-blue-600' : 'bg-slate-400' }}"></span>
                                            <span>{{ $posEnabled ? 'ON · Enabled' : 'OFF · Locked' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <td class="px-4 py-3.5 text-center">
                                    <form method="POST" action="{{ route('admin.sso.identities.toggle-app', $identity) }}" class="inline-block">
                                        @csrf
                                        <input type="hidden" name="app_key" value="resto_cafe">
                                        <input type="hidden" name="is_enabled" value="{{ $restoEnabled ? 0 : 1 }}">
                                        <button type="submit"
                                                data-loading-text="Saving..."
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold border transition {{ $restoEnabled ? 'bg-amber-50 border-amber-300 text-amber-800 hover:bg-amber-100' : 'bg-slate-100 border-slate-200 text-slate-500 hover:bg-slate-200' }}">
                                            <span class="h-2 w-2 rounded-full {{ $restoEnabled ? 'bg-amber-600' : 'bg-slate-400' }}"></span>
                                            <span>{{ $restoEnabled ? 'ON · Availed' : 'OFF · Not Availed' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('admin.sso.identities.toggle-status', $identity) }}" class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition {{ $isActive ? 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                {{ $isActive ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST"
                                              action="{{ route('admin.sso.identities.destroy', $identity) }}"
                                              onsubmit="return confirm('Delete SSO account {{ addslashes($identity->name) }}?')"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-white hover:bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-600 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                    No Central SSO accounts yet. Click <strong>New SSO Account</strong> above to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
