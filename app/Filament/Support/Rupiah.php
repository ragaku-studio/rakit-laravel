<?php

namespace App\Filament\Support;

class Rupiah
{
    public static function format(int|float $amount): string
    {
        return ($amount < 0 ? '-' : '').'Rp'.number_format(abs($amount), 0, ',', '.');
    }

    /**
     * Compact form for stat cards: rb (ribu), jt (juta), M (miliar), T (triliun).
     */
    public static function short(int|float $amount): string
    {
        foreach ([1_000_000_000_000 => ' T', 1_000_000_000 => ' M', 1_000_000 => ' jt', 1_000 => ' rb'] as $size => $unit) {
            if (abs($amount) >= $size) {
                $value = rtrim(rtrim(number_format(abs($amount) / $size, 1, ',', '.'), '0'), ',');

                return ($amount < 0 ? '-' : '').'Rp'.$value.$unit;
            }
        }

        return self::format($amount);
    }
}
