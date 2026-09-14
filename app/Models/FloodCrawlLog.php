<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodCrawlLog extends Model
{
    protected $fillable = [
        'source_name', 'status', 'items_found', 'message', 'duration_ms',
    ];
}
