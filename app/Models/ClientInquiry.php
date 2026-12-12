<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientInquiry extends Model
{
    protected $fillable = [
        'name',
        'company',
        'contact',
        'interest',
        'message',
        'status',
        'ip_address',
    ];
}
