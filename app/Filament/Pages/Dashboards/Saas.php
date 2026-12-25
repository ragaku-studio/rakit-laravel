<?php

namespace App\Filament\Pages\Dashboards;

class Saas extends DashboardPage
{
    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'saas';

    protected static ?string $title = 'SaaS';

    protected string $view = 'filament.pages.saas';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'overview' => [
                'weekly' => [['Total Revenue', '$48,210', '+2.5%'], ['Active Users', '9,528', '+9.5%'], ['Customer Lifetime Value', '$849', '-1.6%'], ['Acquisition Cost', '$112', '+3.5%']],
                'monthly' => [['Total Revenue', '$200,425', '+6.1%'], ['Active Users', '12,904', '+11.2%'], ['Customer Lifetime Value', '$871', '+0.8%'], ['Acquisition Cost', '$108', '-2.1%']],
                'yearly' => [['Total Revenue', '$2,318,900', '+24%'], ['Active Users', '31,760', '+38%'], ['Customer Lifetime Value', '$902', '+4.2%'], ['Acquisition Cost', '$97', '-9.4%']],
            ],
            'funnel' => [
                ['name' => 'Ad Impression', 'class' => 'bg-primary-700', 'values' => [48, 30, 62, 22, 36, 48, 48]],
                ['name' => 'Website Session', 'class' => 'bg-primary-400', 'values' => [28, 30, 34, 14, 25, 28, 28]],
                ['name' => 'New Users', 'class' => 'bg-primary-200', 'values' => [28, 35, 18, 69, 24, 28, 28]],
            ],
            'performance' => [
                'sales' => ['label' => 'Daily Sales', 'total' => '$2,950', 'values' => [23, 31, 27, 39, 21, 17, 17]],
                'online' => ['label' => 'Online Sales', 'total' => '$1,870', 'values' => [18, 22, 30, 26, 33, 20, 24]],
                'users' => ['label' => 'New Users', 'total' => '412', 'values' => [42, 51, 66, 70, 58, 63, 62]],
            ],
            'invoices' => collect([
                ['#DF429', '28 Apr 2026', 'Jihan Aulia', '$473.85', 'Complete'], ['#HTY274', '30 Oct 2026', 'Wahyu Hidayat', '$293.01', 'Complete'], ['#LKE600', '29 May 2026', 'Dewi Anggraini', '$782.01', 'Pending'], ['#HRP447', '20 May 2026', 'Arif Setiawan', '$202.87', 'Cancelled'], ['#WRH647', '13 Mar 2026', 'Bella Safitri', '$490.51', 'Complete'],
            ])->map(fn (array $row): array => [$row[0], $row[1], $row[2], $row[3], ['badge' => $row[4]]])->all(),
            'activities' => [['Fajar Maulana', 'created invoice PQ-4491C', 'Just now'], ['Hana Permata', 'created invoice HK-234G', '15 minutes ago'], ['Ilham Akbar', 'upgraded to Pro plan', '2 hours ago'], ['Kirana Dewi', 'created invoice CK-125NH', '1 week ago']],
        ];
    }
}
