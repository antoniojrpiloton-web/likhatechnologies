<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class ManagedSystem extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'tagline',
        'description',
        'base_url',
        'health_url',
        'monitor_api_url',
        'sso_url',
        'telemetry_api_key',
        'status',
        'last_response_ms',
        'last_checked_at',
        'ssl_expires_at',
        'uptime_30d',
        'is_public',
        'monitoring_enabled',
        'accent_color',
        'sort_order',
    ];

    protected $casts = [
        'last_checked_at' => 'datetime',
        'ssl_expires_at' => 'datetime',
        'uptime_30d' => 'float',
        'is_public' => 'boolean',
        'monitoring_enabled' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $system) {
            if (empty($system->slug)) {
                $system->slug = Str::slug($system->name);
            }
            if (empty($system->telemetry_api_key)) {
                $system->telemetry_api_key = 'lk_' . Str::random(44);
            }
        });
    }

    public function healthChecks(): HasMany
    {
        return $this->hasMany(HealthCheck::class)->latest('checked_at');
    }

    public function latestHealthCheck(): HasOne
    {
        return $this->hasOne(HealthCheck::class)->latestOfMany('checked_at');
    }

    public function telemetryRecords(): HasMany
    {
        return $this->hasMany(SystemTelemetry::class)->latest('reported_at');
    }

    public function latestTelemetry(): HasOne
    {
        return $this->hasOne(SystemTelemetry::class)->latestOfMany('reported_at');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(SystemIncident::class)->latest();
    }

    public function openIncidents(): HasMany
    {
        return $this->hasMany(SystemIncident::class)->where('status', '!=', 'resolved')->latest();
    }

    public function releases(): HasMany
    {
        return $this->hasMany(SoftwareRelease::class)->latest('published_at');
    }

    public function cronMonitors(): HasMany
    {
        return $this->hasMany(CronMonitor::class)->orderBy('name');
    }

    public function errorLogs(): HasMany
    {
        return $this->hasMany(ErrorLog::class)->latest('last_seen_at');
    }

    public function openErrorLogs(): HasMany
    {
        return $this->hasMany(ErrorLog::class)->where('status', '!=', 'resolved')->latest('last_seen_at');
    }

    public function backupLogs(): HasMany
    {
        return $this->hasMany(BackupLog::class)->latest('ran_at');
    }

    public function latestBackup(): HasOne
    {
        return $this->hasOne(BackupLog::class)->latestOfMany('ran_at');
    }

    public function sslDaysRemaining(): ?int
    {
        if (!$this->ssl_expires_at) {
            return null;
        }
        return (int) now()->diffInDays($this->ssl_expires_at, false);
    }

    public function resolvedMonitorApiUrl(): string
    {
        if (!empty($this->monitor_api_url)) {
            return $this->monitor_api_url;
        }

        return rtrim($this->base_url, '/') . '/api/likha-monitor/transactions';
    }

    public function resolvedSsoUrl(): string
    {
        if (!empty($this->sso_url)) {
            return $this->sso_url;
        }

        return rtrim($this->base_url, '/') . '/auth/likha-sso';
    }
}
