<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodHelpline extends Model
{
    protected $fillable = [
        'name', 'phone', 'url', 'notes', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
