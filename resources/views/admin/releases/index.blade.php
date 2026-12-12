@extends('layouts.admin')

@section('title', 'Software Releases (.exe & .apk) — Likha Hub')
@section('header', 'Software Releases & Download Analytics (.exe / .apk)')

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 tabular-nums">
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Published Builds</div>
        <div class="font-display text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_releases'] }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Total Downloads</div>
        <div class="font-display text-2xl font-bold text-blue-600 mt-1">{{ number_format($stats['total_downloads']) }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Windows (.exe) Downloads</div>
        <div class="font-display text-2xl font-bold text-indigo-600 mt-1">{{ number_format($stats['exe_downloads']) }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Android (.apk / .aab) Downloads</div>
        <div class="font-display text-2xl font-bold text-emerald-600 mt-1">{{ number_format($stats['apk_downloads']) }}</div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Releases Table --}}
    <div class="xl:col-span-2 space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between">
                <h2 class="font-display text-sm font-bold text-slate-900">All Hosted Installers &amp; External Links</h2>
                <a href="{{ route('downloads.index') }}" target="_blank" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Public Downloads Page &#8599;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">System &amp; Platform</th>
                            <th class="px-4 py-3 font-semibold">Version</th>
                            <th class="px-4 py-3 font-semibold">File / Source</th>
                            <th class="px-4 py-3 font-semibold">Downloads</th>
                            <th class="px-4 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($releases as $rel)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $rel->system->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $rel->platformLabel() }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-mono font-semibold text-slate-900">v{{ $rel->version }}</span>
                                    <div class="flex items-center gap-1 mt-1 flex-wrap">
                                        @if($rel->is_latest)
                                            <span class="text-[10px] font-semibold rounded bg-emerald-50 border border-emerald-200 text-emerald-700 px-1.5 py-0.5">Latest</span>
                                        @endif
                                        @if($rel->is_mandatory)
                                            <span class="text-[10px] font-semibold rounded bg-rose-50 border border-rose-200 text-rose-700 px-1.5 py-0.5">Mandatory</span>
                                        @endif
                                        @if(!$rel->is_public)
                                            <span class="text-[10px] font-semibold rounded bg-slate-100 text-slate-600 px-1.5 py-0.5">Private</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-mono text-slate-800 truncate max-w-[200px]">{{ $rel->file_name }}</div>
                                    <div class="text-[11px] text-slate-500 flex items-center gap-1.5 mt-0.5">
                                        <span>{{ $rel->formattedSize() }}</span>
                                        @if($rel->isExternalLink())
                                            <span class="rounded bg-indigo-50 border border-indigo-200 text-indigo-700 px-1.5 py-0.5 text-[10px] font-semibold">External Link</span>
                                        @else
                                            <span class="rounded bg-slate-100 text-slate-600 px-1.5 py-0.5 text-[10px] font-medium">Hosted</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-indigo-600 tabular-nums">{{ number_format($rel->download_count) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <button type="button" onclick='openEditReleaseModal(@json($rel))' class="text-slate-700 hover:text-blue-600 font-semibold">Edit</button>
                                    <a href="{{ route('downloads.file', $rel) }}" class="text-blue-600 hover:text-blue-700 font-semibold">Download</a>
                                    @if(!$rel->is_latest)
                                        <form method="POST" action="{{ route('admin.releases.update', $rel) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="make_latest" value="1">
                                            <button type="submit" class="text-emerald-600 hover:text-emerald-700 font-semibold">Set Latest</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.releases.destroy', $rel) }}" class="inline" onsubmit="return confirm('Delete this release?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-700 font-medium">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No software releases added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Recent Download Logs --}}
        <section class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-slate-200/80">
                <h2 class="font-display text-sm font-bold text-slate-900">Recent Download Activity</h2>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($recentDownloads as $dl)
                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-slate-900 font-semibold truncate">
                                {{ $dl->release?->system?->name }} &middot; {{ $dl->release?->file_name }} (v{{ $dl->release?->version }})
                            </div>
                            <div class="text-[11px] text-slate-500 truncate">IP: {{ $dl->ip_address }} &middot; {{ $dl->user_agent }}</div>
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0">{{ $dl->downloaded_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-500">No downloads logged yet.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Upload / Add Link Form --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 h-fit space-y-4 shadow-xs">
        <h2 class="font-display text-sm font-bold text-slate-900">Add Release (.exe / .apk)</h2>

        <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-slate-100 p-1 border border-slate-200 text-xs">
            <button type="button" id="tab-link" onclick="setReleaseSource('link')" class="rounded-lg py-1.5 font-semibold transition">
                External Link (URL)
            </button>
            <button type="button" id="tab-upload" onclick="setReleaseSource('upload')" class="rounded-lg py-1.5 font-semibold transition">
                Upload File
            </button>
        </div>

        <form method="POST" action="{{ route('admin.releases.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">System *</label>
                <select name="managed_system_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    @foreach($systems as $sys)
                        <option value="{{ $sys->id }}">{{ $sys->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Platform *</label>
                <select name="platform" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    <option value="windows_exe">Windows Desktop (.exe)</option>
                    <option value="android_apk">Android Mobile (.apk)</option>
                    <option value="android_aab">Google Play Bundle (.aab)</option>
                    <option value="macos">macOS (.dmg)</option>
                    <option value="linux">Linux (.AppImage)</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Version *</label>
                    <input type="text" name="version" required placeholder="1.0.1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Build #</label>
                    <input type="number" name="build_number" value="1" min="1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>

            {{-- External URL Fields --}}
            <div id="source-link-fields" class="space-y-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Direct Download URL (.exe / .apk link) *</label>
                    <input type="url" id="input-external-url" name="external_url" placeholder="https://github.com/.../LikhaPOS-v1.0.1.apk" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    <p class="text-[11px] text-slate-500 mt-1">Supports GitHub Releases, Google Drive, R2/S3, or any direct download URL.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Display File Name</label>
                        <input type="text" name="file_name" placeholder="LikhaPOS-v1.0.1.apk" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">File Size (MB)</label>
                        <input type="number" step="0.01" min="0" name="file_size_mb" placeholder="e.g. 42.5" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">SHA-256 Checksum (optional)</label>
                    <input type="text" name="sha256_checksum" maxlength="64" placeholder="Optional verification hash" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
                </div>
            </div>

            {{-- File Upload Field --}}
            <div id="source-upload-fields" class="hidden">
                <label class="block font-semibold text-slate-700 mb-1">Binary File (.exe, .apk, .aab, etc.) *</label>
                <input type="file" id="input-binary" name="binary" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-700">
                <p class="text-[11px] text-slate-500 mt-1">File size and SHA-256 checksum are computed automatically.</p>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Release Notes</label>
                <textarea name="release_notes" rows="3" placeholder="What's new or fixed in this build..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900"></textarea>
            </div>
            <div class="space-y-1.5 pt-1 text-slate-700 font-medium">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_latest" value="1" checked class="rounded border-slate-300 text-blue-600"> Mark as Latest Release
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_public" value="1" checked class="rounded border-slate-300 text-blue-600"> Visible on Public Downloads Hub
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_mandatory" value="1" class="rounded border-slate-300 text-blue-600"> Mandatory Update (Force App Upgrade)
                </label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 py-2.5 text-xs font-semibold text-white shadow-xs transition">
                Publish Release
            </button>
        </form>
    </div>
</div>

{{-- Edit Release Modal (AJAX) --}}
<div id="edit-release-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-display text-base font-bold text-slate-900">Edit Software Release</h3>
            <button type="button" onclick="closeEditReleaseModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
        </div>
        <form id="edit-release-form" method="POST" action="" class="p-6 space-y-3 text-xs overflow-y-auto">
            @csrf
            @method('PATCH')
            <input type="hidden" name="edit_full" value="1">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Version *</label>
                    <input type="text" name="version" id="er-version" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Build #</label>
                    <input type="number" name="build_number" id="er-build" min="1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Display File Name *</label>
                <input type="text" name="file_name" id="er-filename" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">External Download URL (Google Drive / GitHub / Direct)</label>
                <input type="url" name="external_url" id="er-url" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">File Size (MB)</label>
                    <input type="number" step="0.01" min="0" name="file_size_mb" id="er-size" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">SHA-256 Checksum</label>
                    <input type="text" name="sha256_checksum" id="er-sha" maxlength="64" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900 font-mono">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Release Notes</label>
                <textarea name="release_notes" id="er-notes" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-900"></textarea>
            </div>
            <div class="flex flex-wrap items-center gap-4 pt-1 text-slate-700 font-medium">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_latest" id="er-latest" value="1" class="rounded border-slate-300 text-blue-600"> Latest</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_public" id="er-public" value="1" class="rounded border-slate-300 text-blue-600"> Public</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_mandatory" id="er-mandatory" value="1" class="rounded border-slate-300 text-blue-600"> Mandatory</label>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditReleaseModal()" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 font-semibold text-slate-700">Cancel</button>
                <button type="submit" data-loading-text="Saving..." class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2 font-semibold text-white shadow-xs">Save Release</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditReleaseModal(rel) {
    document.getElementById('edit-release-form').action = "{{ url('/admin/releases') }}/" + rel.id;
    document.getElementById('er-version').value = rel.version || '';
    document.getElementById('er-build').value = rel.build_number ?? 1;
    document.getElementById('er-filename').value = rel.file_name || '';
    document.getElementById('er-url').value = rel.external_url || '';
    document.getElementById('er-size').value = rel.file_size_bytes > 0 ? (rel.file_size_bytes / 1048576).toFixed(2) : '';
    document.getElementById('er-sha').value = rel.sha256_checksum || '';
    document.getElementById('er-notes').value = rel.release_notes || '';
    document.getElementById('er-latest').checked = Boolean(rel.is_latest);
    document.getElementById('er-public').checked = Boolean(rel.is_public);
    document.getElementById('er-mandatory').checked = Boolean(rel.is_mandatory);
    document.getElementById('edit-release-modal').classList.remove('hidden');
}
function closeEditReleaseModal() {
    document.getElementById('edit-release-modal').classList.add('hidden');
}

function setReleaseSource(mode) {
    const isLink = mode === 'link';
    document.getElementById('source-link-fields').classList.toggle('hidden', !isLink);
    document.getElementById('source-upload-fields').classList.toggle('hidden', isLink);
    document.getElementById('input-external-url').required = isLink;
    document.getElementById('input-binary').required = !isLink;
    if (isLink) {
        document.getElementById('input-binary').value = '';
    } else {
        document.getElementById('input-external-url').value = '';
    }
    const active = 'bg-white text-blue-700 shadow-xs';
    const idle = 'text-slate-600 hover:text-slate-900';
    document.getElementById('tab-link').className = 'rounded-lg py-1.5 font-semibold transition ' + (isLink ? active : idle);
    document.getElementById('tab-upload').className = 'rounded-lg py-1.5 font-semibold transition ' + (!isLink ? active : idle);
}
setReleaseSource('link');
</script>
@endsection
