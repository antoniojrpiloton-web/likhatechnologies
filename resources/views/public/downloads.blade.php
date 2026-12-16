@extends('layouts.public')

@section('title', 'Official Downloads (.exe & .apk) — AnMari Technologies')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">Software Downloads Center</h1>
            <p class="text-sm text-slate-600 mt-1">Official Windows Desktop (.exe), Android Mobile (.apk / .aab), and other platform builds with SHA-256 verification.</p>
        </div>

        <form method="GET" action="{{ route('downloads.index') }}" class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 w-full md:w-auto">
            <select name="system" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-xs">
                <option value="">All Systems</option>
                @foreach($systems as $sys)
                    <option value="{{ $sys->slug }}" @selected(request('system') === $sys->slug)>{{ $sys->name }}</option>
                @endforeach
            </select>
            <select name="platform" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-xs">
                <option value="">All Platforms</option>
                <option value="windows_exe" @selected(request('platform') === 'windows_exe')>Windows (.exe)</option>
                <option value="android_apk" @selected(request('platform') === 'android_apk')>Android (.apk)</option>
                <option value="android_aab" @selected(request('platform') === 'android_aab')>Play Bundle (.aab)</option>
                <option value="macos" @selected(request('platform') === 'macos')>macOS (.dmg)</option>
                <option value="linux" @selected(request('platform') === 'linux')>Linux (.AppImage)</option>
            </select>
        </form>
    </div>

    {{-- Latest Releases --}}
    <section class="space-y-4">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Latest Official Builds</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse($latestReleases as $release)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col justify-between gap-4 shadow-xs">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-blue-600">{{ $release->system->name }}</span>
                            <div class="flex items-center gap-2">
                                @if($release->is_mandatory)
                                    <span class="text-[10px] uppercase font-semibold rounded-full bg-rose-50 border border-rose-200 text-rose-700 px-2 py-0.5">Required Update</span>
                                @endif
                                <span class="text-xs font-mono rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-2.5 py-0.5">v{{ $release->version }} (Build {{ $release->build_number }})</span>
                            </div>
                        </div>

                        <div class="font-display text-lg font-bold text-slate-900">{{ $release->platformLabel() }}</div>
                        <div class="text-xs text-slate-500 font-mono">{{ $release->file_name }} &middot; {{ $release->formattedSize() }}</div>

                        @if($release->release_notes)
                            <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $release->release_notes }}</p>
                        @endif

                        @if($release->sha256_checksum)
                            <div class="rounded-lg bg-slate-50 border border-slate-200 p-2.5">
                                <div class="text-[10px] font-semibold uppercase text-slate-500 mb-1">SHA-256 Checksum</div>
                                <div class="text-[11px] font-mono text-slate-700 break-all">{{ $release->sha256_checksum }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100">
                        <div class="text-xs text-slate-500 tabular-nums">
                            {{ number_format($release->download_count) }} downloads &middot; {{ optional($release->published_at)->format('M d, Y') }}
                        </div>
                        <a href="{{ route('downloads.file', $release) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 sm:py-2 text-xs font-semibold text-white shadow-xs transition">
                            Download Now
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                    No matching latest releases found.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Previous Versions Archive --}}
    @if($archiveReleases->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Previous Versions Archive</h2>
            <div class="rounded-2xl border border-slate-200 bg-white overflow-x-auto shadow-xs">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px]">
                        <tr>
                            <th class="px-4 py-3 font-semibold">System</th>
                            <th class="px-4 py-3 font-semibold">Platform</th>
                            <th class="px-4 py-3 font-semibold">Version</th>
                            <th class="px-4 py-3 font-semibold">File</th>
                            <th class="px-4 py-3 font-semibold">Size</th>
                            <th class="px-4 py-3 font-semibold">Downloads</th>
                            <th class="px-4 py-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($archiveReleases as $rel)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $rel->system->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $rel->platformLabel() }}</td>
                                <td class="px-4 py-3 font-mono text-slate-800">v{{ $rel->version }}</td>
                                <td class="px-4 py-3 font-mono text-slate-500">{{ $rel->file_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $rel->formattedSize() }}</td>
                                <td class="px-4 py-3 text-slate-600 tabular-nums">{{ number_format($rel->download_count) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('downloads.file', $rel) }}" class="text-blue-600 hover:text-blue-700 font-semibold">Download</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
