@extends('layouts.admin')

@section('title', 'Releases & Downloads — Likha Command Center')
@section('header', 'Software Releases & Installers (.exe / .apk / .aab)')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-extrabold text-slate-900 mb-4">Publish New Software Release</h2>
        <form method="POST" action="{{ route('admin.releases.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">System *</label>
                <select name="managed_system_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($systems as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Platform *</label>
                <select name="platform" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="windows_exe">Windows Desktop (.exe)</option>
                    <option value="android_apk">Android Mobile (.apk)</option>
                    <option value="android_aab">Google Play Bundle (.aab)</option>
                    <option value="macos">macOS (.dmg)</option>
                    <option value="linux">Linux (.AppImage)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Version *</label>
                <input type="text" name="version" required placeholder="e.g. 1.0.1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Installer File (.exe, .apk, .aab, .zip) *</label>
                <input type="file" name="installer_file" required class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Build Number</label>
                <input type="number" name="build_number" value="1" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Release Notes / Changelog</label>
                <textarea name="release_notes" rows="2" placeholder="What's new in this version..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="md:col-span-3 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-5 text-xs font-semibold text-slate-700">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_latest" value="1" checked> Mark as Latest</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_public" value="1" checked> Public Download</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_mandatory" value="1"> Mandatory Update</label>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm">
                    Upload &amp; Publish Release
                </button>
            </div>
        </form>
    </div>

    <!-- Releases Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">System &amp; Platform</th>
                        <th class="px-5 py-3">Version</th>
                        <th class="px-5 py-3">File &amp; Size</th>
                        <th class="px-5 py-3">Downloads</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($releases as $r)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $r->system->name }}</div>
                                <div class="text-xs text-slate-500">{{ $r->platformLabel() }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">v{{ $r->version }}</span>
                                @if($r->is_latest)
                                    <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">LATEST</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                <div>{{ $r->file_name }}</div>
                                <div class="text-slate-400">{{ $r->formattedSize() }}</div>
                            </td>
                            <td class="px-5 py-4 font-bold text-slate-900">{{ number_format($r->download_count) }}</td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <a href="{{ route('downloads.file', $r) }}" class="inline-block px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold">Download</a>
                                <form method="POST" action="{{ route('admin.releases.delete', $r) }}" class="inline" onsubmit="return confirm('Delete this release?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-bold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500 text-sm">No releases published yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
