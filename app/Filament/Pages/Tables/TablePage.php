<?php

namespace App\Filament\Pages\Tables;

use Filament\Pages\Page;
use UnitEnum;

abstract class TablePage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Tables';
}
