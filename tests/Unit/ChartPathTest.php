<?php

namespace Tests\Unit;

use App\Filament\Support\ChartPath;
use PHPUnit\Framework\TestCase;

class ChartPathTest extends TestCase
{
    public function test_values_map_from_bottom_to_top_and_the_area_is_closed(): void
    {
        $path = ChartPath::make([0, 10], 10, 100, 50, 0);

        $this->assertSame('M 0 50 C 50 50, 50 0, 100 0', $path['line']);
        $this->assertSame($path['line'].' L 100 50 L 0 50 Z', $path['area']);
    }

    public function test_straight_lines_can_replace_the_curves(): void
    {
        $this->assertSame('M 0 50 L 100 0', ChartPath::make([0, 10], 10, 100, 50, 0, false)['line']);
    }
}
