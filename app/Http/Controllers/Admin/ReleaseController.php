<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DownloadLog;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReleaseController extends Controller
{
    public function index()
    {
        $systems = ManagedSystem::orderBy('sort_order')->orderBy('name')->get();
        $releases = SoftwareRelease::with('system')
            ->orderByDesc('is_latest')
            ->orderByDesc('published_at')
            ->get();

        $recentDownloads = DownloadLog::with('release.system')
            ->latest('downloaded_at')
            ->limit(20)
            ->get();

        $stats = [
            'total_releases' => $releases->count(),
            'total_downloads' => (int) $releases->sum('download_count'),
            'exe_downloads' => (int) $releases->where('platform', 'windows_exe')->sum('download_count'),
            'apk_downloads' => (int) $releases->whereIn('platform', ['android_apk', 'android_aab'])->sum('download_count'),
        ];

        return view('admin.releases.index', compact('systems', 'releases', 'recentDownloads', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'managed_system_id' => ['required', 'exists:managed_systems,id'],
            'platform' => ['required', 'in:windows_exe,android_apk,android_aab,macos,linux'],
            'version' => ['required', 'string', 'max:40'],
            'build_number' => ['nullable', 'integer', 'min:1'],
            'release_notes' => ['nullable', 'string', 'max:5000'],
            'binary' => ['nullable', 'required_without:external_url', 'file', 'max:524288'],
            'external_url' => ['nullable', 'required_without:binary', 'url', 'max:1000'],
            'file_name' => ['nullable', 'string', 'max:255'],
            'file_size_mb' => ['nullable', 'numeric', 'min:0'],
            'sha256_checksum' => ['nullable', 'string', 'max:64'],
        ]);

        $storedPath = null;
        $externalUrl = !empty($data['external_url']) ? trim($data['external_url']) : null;
        $fileSizeBytes = 0;
        $checksum = !empty($data['sha256_checksum']) ? trim($data['sha256_checksum']) : null;

        if ($request->hasFile('binary')) {
            $file = $request->file('binary');
            $originalName = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $directory = "releases/{$data['platform']}";
            $storedPath = $file->storeAs($directory, time() . '_' . $originalName, 'public');
            $fullPath = Storage::disk('public')->path($storedPath);
            $fileSizeBytes = filesize($fullPath) ?: 0;
            $checksum = hash_file('sha256', $fullPath) ?: $checksum;
        } else {
            $pathSegment = basename((string) parse_url((string) $externalUrl, PHP_URL_PATH));
            $fallbackExt = match ($data['platform']) {
                'windows_exe' => '.exe',
                'android_apk' => '.apk',
                'android_aab' => '.aab',
                'macos' => '.dmg',
                'linux' => '.AppImage',
                default => '',
            };
            $originalName = !empty($data['file_name'])
                ? trim($data['file_name'])
                : ($pathSegment && str_contains($pathSegment, '.') ? $pathSegment : "release-v{$data['version']}{$fallbackExt}");
            if (!empty($data['file_size_mb'])) {
                $fileSizeBytes = (int) round(((float) $data['file_size_mb']) * 1048576);
            }
        }

        $isLatest = $request->boolean('is_latest', true);
        if ($isLatest) {
            SoftwareRelease::where('managed_system_id', $data['managed_system_id'])
                ->where('platform', $data['platform'])
                ->update(['is_latest' => false]);
        }

        SoftwareRelease::create([
            'managed_system_id' => $data['managed_system_id'],
            'platform' => $data['platform'],
            'version' => $data['version'],
            'build_number' => (int) ($data['build_number'] ?? 1),
            'file_name' => $originalName,
            'file_path' => $storedPath,
            'external_url' => $externalUrl,
            'file_size_bytes' => $fileSizeBytes,
            'sha256_checksum' => $checksum,
            'release_notes' => $data['release_notes'] ?? null,
            'is_latest' => $isLatest,
            'is_mandatory' => $request->boolean('is_mandatory', false),
            'is_public' => $request->boolean('is_public', true),
            'published_at' => now(),
        ]);

        return back()->with('status', "Release v{$data['version']} ({$originalName}) published.");
    }

    public function update(Request $request, SoftwareRelease $release)
    {
        if ($request->boolean('make_latest')) {
            SoftwareRelease::where('managed_system_id', $release->managed_system_id)
                ->where('platform', $release->platform)
                ->update(['is_latest' => false]);
            $release->update(['is_latest' => true]);
            $msg = "Marked v{$release->version} as latest for {$release->platformLabel()}.";
            return $request->expectsJson()
                ? response()->json(['ok' => true, 'message' => $msg, 'refresh' => true])
                : back()->with('status', $msg);
        }

        if ($request->has('edit_full')) {
            $data = $request->validate([
                'version' => ['required', 'string', 'max:40'],
                'build_number' => ['nullable', 'integer', 'min:1'],
                'file_name' => ['required', 'string', 'max:255'],
                'external_url' => ['nullable', 'url', 'max:1000'],
                'file_size_mb' => ['nullable', 'numeric', 'min:0'],
                'sha256_checksum' => ['nullable', 'string', 'max:64'],
                'release_notes' => ['nullable', 'string', 'max:5000'],
            ]);

            $isLatest = $request->boolean('is_latest');
            if ($isLatest && !$release->is_latest) {
                SoftwareRelease::where('managed_system_id', $release->managed_system_id)
                    ->where('platform', $release->platform)
                    ->update(['is_latest' => false]);
            }

            $update = [
                'version' => $data['version'],
                'build_number' => (int) ($data['build_number'] ?? $release->build_number),
                'file_name' => $data['file_name'],
                'external_url' => !empty($data['external_url']) ? trim($data['external_url']) : $release->external_url,
                'sha256_checksum' => !empty($data['sha256_checksum']) ? trim($data['sha256_checksum']) : null,
                'release_notes' => $data['release_notes'] ?? null,
                'is_latest' => $isLatest,
                'is_public' => $request->boolean('is_public'),
                'is_mandatory' => $request->boolean('is_mandatory'),
            ];
            if (isset($data['file_size_mb']) && $data['file_size_mb'] !== '') {
                $update['file_size_bytes'] = (int) round(((float) $data['file_size_mb']) * 1048576);
            }

            $release->update($update);
            $msg = "Updated release v{$release->version} ({$release->file_name}).";

            return $request->expectsJson()
                ? response()->json(['ok' => true, 'message' => $msg, 'refresh' => true])
                : back()->with('status', $msg);
        }

        $release->update([
            'is_public' => $request->has('toggle_public') ? !$release->is_public : $release->is_public,
            'is_mandatory' => $request->has('toggle_mandatory') ? !$release->is_mandatory : $release->is_mandatory,
        ]);

        $msg = "Updated release v{$release->version}.";
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg, 'refresh' => true])
            : back()->with('status', $msg);
    }

    public function destroy(Request $request, SoftwareRelease $release)
    {
        if ($release->file_path && Storage::disk('public')->exists($release->file_path)) {
            Storage::disk('public')->delete($release->file_path);
        }
        $name = $release->file_name;
        $release->delete();
        $msg = "Deleted release '{$name}'.";

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg, 'refresh' => true])
            : back()->with('status', $msg);
    }
}
