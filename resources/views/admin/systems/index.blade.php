@extends('layouts.admin')

@section('title', 'Company Systems — Likha Hub')
@section('header', 'Managed Company Systems')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Systems List --}}
    <div class="xl:col-span-2 space-y-4">
        @forelse($systems as $sys)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs hover:border-slate-300 transition">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color: {{ $sys->accent_color ?: '#2563EB' }}"></span>
                        <a href="{{ route('admin.systems.show', $sys) }}" class="font-display text-base font-bold text-slate-900 hover:text-blue-600">{{ $sys->name }}</a>
                        <span class="text-[11px] font-medium rounded-md bg-slate-100 px-2 py-0.5 text-slate-600">{{ $sys->category }}</span>
                        <span class="text-[11px] font-semibold rounded-full border px-2 py-0.5 {{ $sys->status === 'operational' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($sys->status === 'down' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                            {{ ucfirst($sys->status) }}
                        </span>
                        @if(!$sys->is_public)
                            <span class="text-[10px] font-semibold rounded bg-slate-100 text-slate-500 px-1.5 py-0.5">Internal Only</span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-500 font-mono truncate">{{ $sys->base_url }} &middot; Health: {{ $sys->health_url }}</div>
                    <div class="text-[11px] text-slate-500 tabular-nums">
                        30d Uptime: <strong class="text-slate-800">{{ number_format($sys->uptime_30d, 2) }}%</strong>
                        &middot; Latency: <strong class="text-slate-800">{{ $sys->last_response_ms ? $sys->last_response_ms . 'ms' : '—' }}</strong>
                        &middot; Releases: <strong class="text-slate-800">{{ $sys->releases->count() }}</strong>
                        &middot; Open Incidents: <strong class="{{ $sys->openIncidents->count() > 0 ? 'text-amber-600' : 'text-slate-800' }}">{{ $sys->openIncidents->count() }}</strong>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0 flex-wrap">
                    <a href="{{ route('admin.systems.live-transactions', $sys) }}" class="rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition">
                        Live Txns
                    </a>
                    <a href="{{ route('admin.systems.sso', $sys) }}" target="_blank" class="rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition">
                        SSO Admin &#8599;
                    </a>
                    <button type="button" onclick='openEditSystemModal(@json($sys))' class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition">
                        Edit
                    </button>
                    <form method="POST" action="{{ route('admin.systems.check', $sys) }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition">
                            Check Now
                        </button>
                    </form>
                    <a href="{{ route('admin.systems.show', $sys) }}" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs transition">
                        Monitor &amp; Keys
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                No company systems added yet. Use the form on the right to register your first system.
            </div>
        @endforelse
    </div>

    {{-- Add New Company System --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 h-fit space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">Add Company System</h2>
        <form method="POST" action="{{ route('admin.systems.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">System Name *</label>
                <input type="text" name="name" required placeholder="e.g. AnMari POS, LikhaHR, LikhaCRM"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Category *</label>
                <input type="text" name="category" required value="SaaS Platform"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" placeholder="Short summary shown on public hub"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Base URL *</label>
                <input type="url" name="base_url" required placeholder="https://pos.likhatechnologies.online"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Health Check URL *</label>
                <input type="url" name="health_url" required placeholder="https://pos.likhatechnologies.online/up"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Accent Color</label>
                    <input type="color" name="accent_color" value="#2563EB"
                           class="w-full h-9 rounded-xl border border-slate-300 bg-white px-1 py-1">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="0" min="0"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-blue-500 focus:outline-none"></textarea>
            </div>
            <div class="flex items-center gap-4 pt-1">
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="is_public" value="1" checked class="rounded border-slate-300 text-blue-600">
                    Public Status Page
                </label>
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="monitoring_enabled" value="1" checked class="rounded border-slate-300 text-blue-600">
                    Enable Auto-Check
                </label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-xs font-semibold text-white shadow-xs transition">
                Register System &amp; Generate API Key
            </button>
        </form>
    </div>
</div>

{{-- Edit System Modal (AJAX) --}}
<div id="edit-system-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-display text-base font-bold text-slate-900">Edit Company System</h3>
            <button type="button" onclick="closeEditSystemModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
        </div>
        <form id="edit-system-form" method="POST" action="" class="p-6 space-y-3 text-xs overflow-y-auto">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">System Name *</label>
                    <input type="text" name="name" id="es-name" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Category *</label>
                    <input type="text" name="category" id="es-category" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status</label>
                    <select name="status" id="es-status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                        <option value="operational">Operational</option>
                        <option value="degraded">Degraded</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="down">Down</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Color</label>
                        <input type="color" name="accent_color" id="es-color" class="w-full h-9 rounded-xl border border-slate-300 bg-white px-1 py-1">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Order</label>
                        <input type="number" name="sort_order" id="es-order" min="0" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    </div>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" id="es-tagline" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Base URL *</label>
                    <input type="url" name="base_url" id="es-base-url" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Health Check URL *</label>
                    <input type="url" name="health_url" id="es-health-url" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Live Monitor API URL</label>
                    <input type="url" name="monitor_api_url" id="es-monitor-url" placeholder="Auto from Base URL" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">SSO Endpoint URL</label>
                    <input type="url" name="sso_url" id="es-sso-url" placeholder="Auto from Base URL" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" id="es-description" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900"></textarea>
            </div>
            <div class="flex items-center gap-5 pt-1">
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="is_public" id="es-public" value="1" class="rounded border-slate-300 text-blue-600"> Public Status Page
                </label>
                <label class="flex items-center gap-2 text-slate-700 font-medium">
                    <input type="checkbox" name="monitoring_enabled" id="es-monitoring" value="1" class="rounded border-slate-300 text-blue-600"> Auto-Check
                </label>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditSystemModal()" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 font-semibold text-slate-700">Cancel</button>
                <button type="submit" data-loading-text="Saving..." class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2 font-semibold text-white shadow-xs">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditSystemModal(sys) {
    const form = document.getElementById('edit-system-form');
    form.action = "{{ url('/admin/systems') }}/" + sys.id;
    document.getElementById('es-name').value = sys.name || '';
    document.getElementById('es-category').value = sys.category || '';
    document.getElementById('es-status').value = sys.status || 'operational';
    document.getElementById('es-color').value = sys.accent_color || '#2563EB';
    document.getElementById('es-order').value = sys.sort_order ?? 0;
    document.getElementById('es-tagline').value = sys.tagline || '';
    document.getElementById('es-base-url').value = sys.base_url || '';
    document.getElementById('es-health-url').value = sys.health_url || '';
    document.getElementById('es-monitor-url').value = sys.monitor_api_url || '';
    document.getElementById('es-sso-url').value = sys.sso_url || '';
    document.getElementById('es-description').value = sys.description || '';
    document.getElementById('es-public').checked = Boolean(sys.is_public);
    document.getElementById('es-monitoring').checked = Boolean(sys.monitoring_enabled);
    document.getElementById('edit-system-modal').classList.remove('hidden');
}
function closeEditSystemModal() {
    document.getElementById('edit-system-modal').classList.add('hidden');
}
</script>
@endsection
