<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodCountryStat extends Model
{
    protected $table = 'flood_country_stats';

    protected $fillable = [
        'slug',
        'name',
        'country_code',
        'missing',
        'deaths',
        'source_name',
        'source_url',
        'reported_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'missing' => 'integer',
            'deaths' => 'integer',
            'reported_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
