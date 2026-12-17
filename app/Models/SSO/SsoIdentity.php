<?php

namespace App\Models\SSO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SsoIdentity extends Model
{
    protected $table = 'anmari_sso_identities';

    protected $fillable = [
        'uuid',
        'email',
        'phone',
        'name',
        'business_name',
        'external_tenant_id',
        'password',
        'quick_pin_hash',
        'google_id',
        'avatar',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'quick_pin_hash',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function appAccess(): HasMany
    {
        return $this->hasMany(SsoAppAccess::class, 'identity_id');
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(SsoToken::class, 'identity_id');
    }
}
