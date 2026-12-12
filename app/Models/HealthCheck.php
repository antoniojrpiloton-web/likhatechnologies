<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthCheck extends Model
{
    protected $fillable = [
        'managed_system_id',
        'status_code',
        'is_up',
        'response_time_ms',
        'ssl_valid',
        'ssl_expires_at',
        'error_message',
        'checked_at',
    ];

    protected $casts = [
        'is_up' => 'boolean',
        'ssl_valid' => 'boolean',
        'ssl_expires_at' => 'datetime',
        'checked_at' => 'datetime',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }
}
