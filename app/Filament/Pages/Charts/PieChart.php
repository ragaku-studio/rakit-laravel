<?php

namespace App\Filament\Pages\Charts;

class PieChart extends ChartPage
{
    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'charts/pie';

    protected static ?string $title = 'Pie Chart';

    protected string $view = 'filament.pages.charts.pie';
}
