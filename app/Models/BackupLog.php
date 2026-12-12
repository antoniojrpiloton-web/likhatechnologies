<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupLog extends Model
{
    protected $fillable = [
        'managed_system_id',
        'backup_type',
        'storage_disk',
        'file_name',
        'size_mb',
        'duration_seconds',
        'status',
        'notes',
        'ran_at',
    ];

    protected $casts = [
        'size_mb' => 'float',
        'ran_at' => 'datetime',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }
}
