<?php

namespace App\Filament\Pages\Charts;

use Filament\Pages\Page;
use UnitEnum;

abstract class ChartPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Charts';
}
