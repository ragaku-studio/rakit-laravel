<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class StatisticsOverviewWidget extends Widget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.statistics-overview-widget';

    protected int|string|array $columnSpan = 'full';

    public string $activeTab = 'overview';

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['overview', 'sales', 'revenue'], true)) {
            $this->activeTab = $tab;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $datasets = [
            'overview' => [
                'primary' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235],
                'secondary' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140],
            ],
            'sales' => [
                'primary' => [140, 165, 152, 188, 172, 160, 194, 212, 198, 224, 232, 245],
                'secondary' => [55, 62, 58, 74, 80, 76, 92, 108, 102, 128, 136, 152],
            ],
            'revenue' => [
                'primary' => [110, 128, 145, 138, 160, 182, 175, 198, 215, 206, 228, 248],
                'secondary' => [32, 48, 52, 61, 68, 79, 88, 104, 118, 125, 142, 166],
            ],
        ];

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $current = $datasets[$this->activeTab] ?? $datasets['overview'];

        return [
            'months' => $months,
            'primary' => $current['primary'],
            'secondary' => $current['secondary'],
            'activeTab' => $this->activeTab,
            'dateRange' => 'Jan – Dec '.now()->year,
        ];
    }
}
