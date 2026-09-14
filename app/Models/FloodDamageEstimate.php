<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloodDamageEstimate extends Model
{
    protected $table = 'flood_damage_estimates';

    protected $fillable = [
        'slug',
        'label',
        'amount_npr',
        'amount_usd',
        'details',
        'source_name',
        'source_url',
        'reported_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount_npr' => 'integer',
            'amount_usd' => 'integer',
            'reported_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public static function formatNpr(int $amount): string
    {
        $kharba = 100_000_000_000; // 1 kharba = 100 arba
        $arba = 1_000_000_000;     // 1 arba = 100 crore
        $crore = 10_000_000;

        if ($amount >= $kharba) {
            $wholeKharba = intdiv($amount, $kharba);
            $remainderArba = intdiv($amount % $kharba, $arba);
            if ($wholeKharba >= 1 && $remainderArba >= 1) {
                return 'Rs '.$wholeKharba.' kharba '.$remainderArba.' arba';
            }
            if ($wholeKharba >= 1 && ($amount % $kharba) === 0) {
                return 'Rs '.$wholeKharba.' kharba';
            }
            $k = $amount / $kharba;

            return 'Rs '.rtrim(rtrim(number_format($k, 2, '.', ''), '0'), '.').' kharba';
        }
        if ($amount >= $arba) {
            $a = $amount / $arba;

            return 'Rs '.rtrim(rtrim(number_format($a, 2, '.', ''), '0'), '.').' arba';
        }
        if ($amount >= $crore) {
            $c = $amount / $crore;

            return 'Rs '.rtrim(rtrim(number_format($c, 2, '.', ''), '0'), '.').' crore';
        }

        return 'Rs '.number_format($amount);
    }

    public static function formatUsd(int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            $b = $amount / 1_000_000_000;

            return '$'.rtrim(rtrim(number_format($b, 2, '.', ''), '0'), '.').' billion';
        }
        if ($amount >= 1_000_000) {
            $m = $amount / 1_000_000;

            return '$'.rtrim(rtrim(number_format($m, 2, '.', ''), '0'), '.').' million';
        }

        return '$'.number_format($amount);
    }
}
