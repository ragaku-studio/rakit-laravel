<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CustomersDemographicWidget;
use App\Filament\Widgets\MonthlyTargetWidget;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\StatisticsOverviewWidget;
use App\Filament\Widgets\TopMetricsWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use UnitEnum;

class Dashboard extends BaseDashboard
{
    protected static string|UnitEnum|null $navigationGroup = 'Dashboard';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Ecommerce';

    public static function getNavigationIcon(): ?string
    {
        return null;
    }

    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'xl' => 12,
        ];
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [
            TopMetricsWidget::class,
            MonthlyTargetWidget::class,
            StatisticsOverviewWidget::class,
            CustomersDemographicWidget::class,
            RecentOrdersWidget::class,
        ];
    }
}
