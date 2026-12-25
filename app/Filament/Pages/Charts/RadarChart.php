<?php

namespace App\Filament\Pages\Charts;

class RadarChart extends ChartPage
{
    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'charts/radar';

    protected static ?string $title = 'Radar Chart';

    protected string $view = 'filament.pages.charts.radar';
}
