<?php

namespace App\Filament\Pages\Charts;

class RadialChart extends ChartPage
{
    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'charts/radial';

    protected static ?string $title = 'Radial Chart';

    protected string $view = 'filament.pages.charts.radial';
}
