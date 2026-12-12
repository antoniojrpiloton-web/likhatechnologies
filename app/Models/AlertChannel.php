<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertChannel extends Model
{
    protected $fillable = [
        'name',
        'type',
        'config',
        'min_severity',
        'is_enabled',
        'last_sent_at',
        'last_error',
    ];

    protected $casts = [
        'config' => 'array',
        'is_enabled' => 'boolean',
        'last_sent_at' => 'datetime',
    ];

    public function severityRank(string $severity): int
    {
        return match ($severity) {
            'critical' => 3,
            'warning' => 2,
            default => 1,
        };
    }

    public function acceptsSeverity(string $severity): bool
    {
        return $this->severityRank($severity) >= $this->severityRank($this->min_severity);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'email' => 'Email',
            'telegram' => 'Telegram Bot',
            'discord' => 'Discord Webhook',
            'webhook' => 'Custom Webhook',
            default => ucfirst($this->type),
        };
    }
}
