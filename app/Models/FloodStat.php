<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodStat extends Model
{
    protected $fillable = [
        'deaths', 'missing', 'injured', 'rescued',
        'affected_families', 'bridges_damaged', 'districts',
        'summary', 'details', 'lede_np', 'lede_en', 'headline_np', 'headline_en',
        'source_name', 'source_url', 'reported_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'details' => 'array',
        ];
    }
}
