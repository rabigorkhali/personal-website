<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodReliefFundStat extends Model
{
    protected $table = 'flood_relief_fund_stats';

    protected $fillable = [
        'slug',
        'label',
        'amount_npr',
        'amount_usd',
        'period_note',
        'details',
        'source_name',
        'source_url',
        'reported_at',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount_npr' => 'integer',
            'amount_usd' => 'integer',
            'reported_at' => 'datetime',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
