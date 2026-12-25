<?php

namespace App\Filament\Pages\Forms;

use Filament\Pages\Page;
use UnitEnum;

abstract class FormPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Forms';
}
