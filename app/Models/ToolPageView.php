<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolPageView extends Model
{
    protected $fillable = [
        'page',
        'ip_hash',
        'hour_bucket',
        'hits',
        'user_agent',
    ];
}
