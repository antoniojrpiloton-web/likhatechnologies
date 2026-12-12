<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemTelemetry extends Model
{
    protected $table = 'system_telemetry';

    protected $fillable = [
        'managed_system_id',
        'active_tenants',
        'total_users',
        'online_terminals',
        'daily_transactions',
        'daily_revenue',
        'active_subscriptions',
        'expiring_soon_count',
        'queue_pending',
        'failed_jobs',
        'disk_used_pct',
        'memory_used_pct',
        'cpu_load',
        'db_connections',
        'db_size_mb',
        'db_slow_queries',
        'cache_hit_rate',
        'last_backup_at',
        'last_backup_size_mb',
        'last_backup_status',
        'php_version',
        'laravel_version',
        'app_version',
        'active_app_versions',
        'extra_metrics',
        'reported_at',
    ];

    protected $casts = [
        'daily_revenue' => 'float',
        'disk_used_pct' => 'float',
        'memory_used_pct' => 'float',
        'cpu_load' => 'float',
        'db_size_mb' => 'float',
        'cache_hit_rate' => 'float',
        'last_backup_at' => 'datetime',
        'last_backup_size_mb' => 'float',
        'active_app_versions' => 'array',
        'extra_metrics' => 'array',
        'reported_at' => 'datetime',
    ];

    public function system(): BelongsTo
    {
        return $this->belongsTo(ManagedSystem::class, 'managed_system_id');
    }
}
