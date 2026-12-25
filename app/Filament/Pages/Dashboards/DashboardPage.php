<?php

namespace App\Filament\Pages\Dashboards;

use Filament\Pages\Page;
use UnitEnum;

abstract class DashboardPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Dashboard';

    protected const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
}
