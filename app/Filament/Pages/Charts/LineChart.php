<?php

namespace App\Filament\Pages\Charts;

class LineChart extends ChartPage
{
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'charts/line';

    protected static ?string $title = 'Line Chart';

    protected string $view = 'filament.pages.charts.line';
}
