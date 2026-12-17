<?php

namespace App\Models\SSO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoHandoff extends Model
{
    protected $table = 'anmari_sso_handoffs';

    protected $fillable = [
        'identity_id',
        'source_app',
        'target_app',
        'code_hash',
        'expires_at',
        'used_at',
        'ip_address',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function identity(): BelongsTo
    {
        return $this->belongsTo(SsoIdentity::class, 'identity_id');
    }
}
