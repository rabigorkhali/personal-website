<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodPmUpdate extends Model
{
    protected $table = 'flood_pm_updates';

    protected $fillable = [
        'title',
        'body',
        'source_name',
        'source_url',
        'happened_at',
        'fingerprint',
        'is_manual',
    ];

    protected function casts(): array
    {
        return [
            'happened_at' => 'datetime',
            'is_manual' => 'boolean',
        ];
    }
}
