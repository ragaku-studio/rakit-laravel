<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class MonthlyTargetWidget extends Widget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.monthly-target-widget';

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'xl' => 5,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $target = 20000;
        $revenue = 15110;
        $percentage = $revenue / $target * 100;

        return [
            'percentage' => $percentage,
            'delta' => '+10%',
            'message' => 'You earned $3,287 today. Revenue is higher than last month, keep up your good work!',
            'summary' => [
                ['label' => 'Target', 'value' => '$20K', 'trendingUp' => false],
                ['label' => 'Revenue', 'value' => '$15.1K', 'trendingUp' => true],
                ['label' => 'Today', 'value' => '$3.3K', 'trendingUp' => true],
            ],
        ];
    }
}
