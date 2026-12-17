<?php

namespace App\Models\SSO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoAppAccess extends Model
{
    protected $table = 'anmari_sso_app_access';

    protected $fillable = [
        'identity_id',
        'app_key',
        'is_enabled',
        'restriction_reason',
        'expires_at',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function identity(): BelongsTo
    {
        return $this->belongsTo(SsoIdentity::class, 'identity_id');
    }
}
