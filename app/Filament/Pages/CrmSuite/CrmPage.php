<?php

namespace App\Filament\Pages\CrmSuite;

use Filament\Pages\Page;
use UnitEnum;

abstract class CrmPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'CRM';
}
