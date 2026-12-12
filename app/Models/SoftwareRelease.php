<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftwareRelease extends Model
{
    protected $fillable = [
        'managed_system_id',
        'platform',
        'version',
        'build_number',
        'file_name',
        'file_path',
        'external_url',
        'file_size_bytes',
        'sha256_checksum',
        'release_notes',
        'is_latest',
        'is_mandatory',
        'is_public',
        'download_count',
        'published_at',
    ];

    protected $casts = [
        'is_latest' => 'boolean',
        'is_mandatory' => 'boolean',
        'is_public' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class);
    }

    public function platformLabel(): string
    {
        return match ($this->platform) {
            'windows_exe' => 'Windows Desktop (.exe)',
            'android_apk' => 'Android Mobile (.apk)',
            'android_aab' => 'Google Play Bundle (.aab)',
            'macos' => 'macOS (.dmg)',
            'linux' => 'Linux (.AppImage)',
            default => strtoupper($this->platform),
        };
    }

    public function isExternalLink(): bool
    {
        return !empty($this->external_url) && empty($this->file_path);
    }

    /**
     * Resolve external URL to a direct-download URL (auto-converts Google Drive share links).
     */
    public function resolvedExternalUrl(): ?string
    {
        $url = trim((string) $this->external_url);
        if ($url === '') {
            return null;
        }

        // Google Drive: https://drive.google.com/file/d/{FILE_ID}/view...
        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#', $url, $m)) {
            return 'https://drive.google.com/uc?export=download&id=' . $m[1];
        }

        // Google Drive: https://drive.google.com/open?id={FILE_ID}
        if (preg_match('#drive\.google\.com/open\?.*id=([a-zA-Z0-9_-]+)#', $url, $m)) {
            return 'https://drive.google.com/uc?export=download&id=' . $m[1];
        }

        return $url;
    }

    public function formattedSize(): string
    {
        $bytes = (int) $this->file_size_bytes;
        if ($bytes <= 0 && $this->isExternalLink()) {
            return 'External Link';
        }
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
