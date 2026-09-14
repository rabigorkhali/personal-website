<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodNews extends Model
{
    protected $table = 'flood_news';

    protected $fillable = [
        'title', 'summary', 'url', 'source_name', 'source_type',
        'published_at', 'is_flood_related', 'extracted_stats',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_flood_related' => 'boolean',
            'extracted_stats' => 'array',
        ];
    }
}
