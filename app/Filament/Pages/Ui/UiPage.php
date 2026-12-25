<?php

namespace App\Filament\Pages\Ui;

use Filament\Pages\Page;
use UnitEnum;

abstract class UiPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'UI Elements';
}
