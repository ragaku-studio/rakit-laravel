<?php

namespace App\Filament\Support;

/**
 * PPN per PMK 131/2024: the rate is 12%. Luxury goods are taxed on the full price,
 * everything else on an 11/12 "DPP nilai lain", which works out to 11%.
 */
class Ppn
{
    public const RATE = 0.12;

    /**
     * @return array{dpp: int, ppn: int, total: int}
     */
    public static function calculate(int $subtotal, bool $luxury = false): array
    {
        $dpp = $luxury ? $subtotal : (int) round($subtotal * 11 / 12);
        $ppn = (int) round($dpp * self::RATE);

        return ['dpp' => $dpp, 'ppn' => $ppn, 'total' => $subtotal + $ppn];
    }
}
