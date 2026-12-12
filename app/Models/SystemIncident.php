<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemIncident extends Model
{
    protected $fillable = [
        'managed_system_id',
        'severity',
        'source',
        'title',
        'message',
        'context',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'context' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }
}
