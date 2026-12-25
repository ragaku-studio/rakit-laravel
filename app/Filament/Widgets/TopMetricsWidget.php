<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class TopMetricsWidget extends Widget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.top-metrics-widget';

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'xl' => 7,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [
                [
                    'label' => 'Customers',
                    'value' => '3,782',
                    'delta' => '11.01%',
                    'positive' => true,
                    'icon' => 'users',
                ],
                [
                    'label' => 'Orders',
                    'value' => '5,359',
                    'delta' => '9.05%',
                    'positive' => false,
                    'icon' => 'cube',
                ],
            ],
            'sales' => [
                ['month' => 'Jan', 'orders' => 412],
                ['month' => 'Feb', 'orders' => 528],
                ['month' => 'Mar', 'orders' => 468],
                ['month' => 'Apr', 'orders' => 655],
                ['month' => 'May', 'orders' => 389],
                ['month' => 'Jun', 'orders' => 331],
                ['month' => 'Jul', 'orders' => 447],
                ['month' => 'Aug', 'orders' => 461],
                ['month' => 'Sep', 'orders' => 298],
                ['month' => 'Oct', 'orders' => 214],
                ['month' => 'Nov', 'orders' => 702],
                ['month' => 'Dec', 'orders' => 454],
            ],
        ];
    }
}
