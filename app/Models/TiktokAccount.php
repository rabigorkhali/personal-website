<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TiktokAccount extends Model
{
    protected $fillable = [
        'user_id',
        'open_id',
        'display_name',
        'username',
        'avatar_url',
        'access_token',
        'refresh_token',
        'expires_at',
        'refresh_expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'refresh_expires_at' => 'datetime',
    ];
}
