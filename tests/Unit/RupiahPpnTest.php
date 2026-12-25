<?php

namespace Tests\Unit;

use App\Filament\Support\Ppn;
use App\Filament\Support\Rupiah;
use PHPUnit\Framework\TestCase;

class RupiahPpnTest extends TestCase
{
    public function test_amounts_use_indonesian_separators(): void
    {
        $this->assertSame('Rp1.250.000', Rupiah::format(1250000));
        $this->assertSame('-Rp500', Rupiah::format(-500));
        $this->assertSame('Rp1,3 jt', Rupiah::short(1250000));
        $this->assertSame('Rp2 M', Rupiah::short(2_000_000_000));
    }

    public function test_non_luxury_supplies_are_taxed_at_an_effective_eleven_percent(): void
    {
        $this->assertSame(['dpp' => 11_000_000, 'ppn' => 1_320_000, 'total' => 13_320_000], Ppn::calculate(12_000_000));
    }

    public function test_luxury_goods_are_taxed_on_the_full_price(): void
    {
        $this->assertSame(['dpp' => 12_000_000, 'ppn' => 1_440_000, 'total' => 13_440_000], Ppn::calculate(12_000_000, true));
    }
}
