<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodPerson extends Model
{
    protected $table = 'flood_people';

    protected $fillable = [
        'status',
        'name',
        'age',
        'gender',
        'address',
        'district',
        'hospital',
        'injury_detail',
        'notes',
        'source_name',
        'source_url',
        'reported_at',
        'is_identified',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'is_identified' => 'boolean',
        ];
    }
}
