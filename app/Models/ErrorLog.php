<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErrorLog extends Model
{
    protected $fillable = [
        'managed_system_id',
        'platform',
        'app_version',
        'level',
        'exception_class',
        'message',
        'file',
        'line',
        'stack_trace',
        'fingerprint',
        'occurrences',
        'first_seen_at',
        'last_seen_at',
        'user_identifier',
        'device_info',
        'context',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'resolved_at' => 'datetime',
        'device_info' => 'array',
        'context' => 'array',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }

    public function platformLabel(): string
    {
        return match ($this->platform) {
            'windows_exe' => 'Windows (.exe)',
            'android_apk' => 'Android (.apk)',
            'web' => 'Web App',
            'api' => 'API',
            'worker' => 'Queue Worker',
            default => strtoupper($this->platform),
        };
    }
}
