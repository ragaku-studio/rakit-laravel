<?php

namespace App\Filament\Pages\Charts;

class BarChart extends ChartPage
{
    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'charts/bar';

    protected static ?string $title = 'Bar Chart';

    protected string $view = 'filament.pages.charts.bar';
}
