<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodMapArea extends Model
{
    protected $table = 'flood_map_areas';

    protected $fillable = [
        'slug',
        'name',
        'district',
        'lat',
        'lng',
        'severity',
        'note',
        'mention_count',
        'last_mentioned_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'mention_count' => 'integer',
            'last_mentioned_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
