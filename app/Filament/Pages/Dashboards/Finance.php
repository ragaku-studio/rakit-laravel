<?php

namespace App\Filament\Pages\Dashboards;

class Finance extends DashboardPage
{
    protected static ?int $navigationSort = 7;

    protected static ?string $slug = 'finance';

    protected static ?string $title = 'Finance';

    protected string $view = 'filament.pages.finance';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [['Total Balance', '$24,830', '+3.2%', 'heroicon-o-wallet'], ['Monthly Income', '$5,200', '-3.2%', 'heroicon-o-arrow-trending-up'], ['Total Spent', '$3,831', '+2.9%', 'heroicon-o-credit-card'], ['Saving Rate', '26.1%', '+1.4%', 'heroicon-o-shield-check']],
            'cashflow' => [
                ['name' => 'Income', 'class' => 'bg-primary-600', 'values' => [10, 6, 16, 5, 7, 10, 10, 10, 9, 11, 9, 10]],
                ['name' => 'Expense', 'class' => 'bg-primary-200', 'values' => [10, 6, 3, 14, 4, 6, 8, 5, 5, 7, 5, 6]],
            ],
            'months' => self::MONTHS,
            'spending' => [['label' => 'Activity', 'value' => 3300, 'class' => 'bg-primary-700'], ['label' => 'Online Purchases', 'value' => 2100, 'class' => 'bg-sky-400'], ['label' => 'Groceries', 'value' => 1200, 'class' => 'bg-violet-400'], ['label' => 'Digital Goods', 'value' => 1600, 'class' => 'bg-pink-400'], ['label' => 'Stationery', 'value' => 700, 'class' => 'bg-emerald-400'], ['label' => 'Others', 'value' => 1858, 'class' => 'bg-gray-300']],
            'recent' => [['Payment Received', 'Cashback rewards', '+$139.50', '20 Dec'], ['Streaming Subscription', 'December charge', '-$36.24', '18 Dec'], ['Money received', 'Invoice klien', '+$590.00', '12 Dec'], ['Ads Payout', 'Monthly payout', '+$236.24', '08 Dec'], ['Money received', 'Invoice klien', '+$1,093.00', '02 Dec']],
            'transactions' => collect([
                ['NIV_034834', 'Hotel Booking', '$9,234.87', '15 Dec 2026', 'Completed'], ['NIV_034345', 'Online Shopping', '$4,567.23', '12 Dec 2026', 'Completed'], ['NIV_093854', 'Software Purchase', '$2,101.76', '09 Dec 2026', 'In Progress'], ['NIV_005378', 'Utility Bill Payment', '$890.45', '04 Dec 2026', 'Completed'], ['NIV_823930', 'Online Course Enrollment', '$1,223.90', '01 Dec 2026', 'Completed'],
            ])->map(fn (array $row): array => [$row[0], $row[1], $row[2], $row[3], ['badge' => $row[4]]])->all(),
        ];
    }
}
