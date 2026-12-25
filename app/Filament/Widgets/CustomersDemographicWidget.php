<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class CustomersDemographicWidget extends Widget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.customers-demographic-widget';

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'xl' => 5,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $regions = [
            ['code' => 'ID', 'name' => 'Indonesia', 'customers' => 2379, 'color' => 'var(--primary-800)'],
            ['code' => 'SG', 'name' => 'Singapore', 'customers' => 856, 'color' => 'var(--primary-500)'],
            ['code' => 'MY', 'name' => 'Malaysia', 'customers' => 547, 'color' => '#f3b41b'],
        ];

        $total = array_sum(array_column($regions, 'customers'));

        return [
            'regions' => array_map(
                fn (array $region): array => [...$region, 'pct' => round($region['customers'] / $total * 100, 1)],
                $regions,
            ),
        ];
    }
}
