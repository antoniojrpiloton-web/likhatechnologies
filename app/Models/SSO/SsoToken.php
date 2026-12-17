<?php

namespace App\Models\SSO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoToken extends Model
{
    protected $table = 'anmari_sso_tokens';

    protected $fillable = [
        'identity_id',
        'token_hash',
        'app_key',
        'device_name',
        'last_used_at',
        'expires_at',
        'revoked_at',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function identity(): BelongsTo
    {
        return $this->belongsTo(SsoIdentity::class, 'identity_id');
    }
}
