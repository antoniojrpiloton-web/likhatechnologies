<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CronMonitor extends Model
{
    protected $fillable = [
        'managed_system_id',
        'name',
        'slug',
        'schedule_expression',
        'expected_interval_minutes',
        'grace_minutes',
        'ping_token',
        'last_status',
        'last_ping_at',
        'last_duration_ms',
        'last_output',
        'is_enabled',
    ];

    protected $casts = [
        'last_ping_at' => 'datetime',
        'is_enabled' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $cron) {
            if (empty($cron->slug)) {
                $cron->slug = Str::slug($cron->name);
            }
            if (empty($cron->ping_token)) {
                $cron->ping_token = 'cron_' . Str::random(32);
            }
        });
    }

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }

    public function isOverdue(): bool
    {
        if (!$this->is_enabled || !$this->last_ping_at) {
            return false;
        }

        $deadline = $this->last_ping_at->copy()->addMinutes($this->expected_interval_minutes + $this->grace_minutes);
        return now()->greaterThan($deadline);
    }
}
