<?php

namespace App\Filament\Pages\Dashboards;

class Marketing extends DashboardPage
{
    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'marketing';

    protected static ?string $title = 'Marketing';

    protected string $view = 'filament.pages.marketing';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [['Avg. Client Rating', '7.8/10', '+20%', 'heroicon-o-star'], ['Instagram Followers', '5,934', '-3.59%', 'heroicon-o-users'], ['Total Revenue', '$9,758', '+15%', 'heroicon-o-currency-dollar']],
            'months' => self::MONTHS,
            'traffic' => [7500, 12500, 5500, 5000, 3000, 5000, 4500, 18500, 12000, 3500, 11000, 6500],
            'periods' => [
                'today' => [['New Subscribers', '1,248', '+2.40%', [3, 4, 3, 5, 6, 5, 8, 9, 10]], ['Conversion Rate', '4.8%', '-0.85%', [9, 8, 7, 6, 5, 4, 5, 4, 3]], ['Page Bounce Rate', '32.4%', '+1.15%', [2, 3, 4, 3, 6, 5, 8, 7, 9]]],
                'week' => [['New Subscribers', '8,412', '+5.10%', [4, 6, 5, 7, 6, 9, 11]], ['Conversion Rate', '5.1%', '+0.30%', [4, 5, 4, 6, 6, 7, 8]], ['Page Bounce Rate', '34.0%', '-1.60%', [9, 8, 9, 7, 6, 6, 5]]],
                'month' => [['New Subscribers', '31,906', '+11.8%', [3, 5, 8, 7, 10, 12, 15]], ['Conversion Rate', '4.6%', '-0.20%', [7, 8, 6, 6, 5, 6, 5]], ['Page Bounce Rate', '33.1%', '+0.45%', [5, 5, 6, 5, 7, 6, 7]]],
            ],
            'campaigns' => collect([
                ['Nadia Putri', 'Grow your brand by storytelling', 'Instagram', 'Success'],
                ['Bima Saputra', 'Make better ideas with design', 'Facebook', 'Pending'],
                ['Sari Wulandari', 'Increase your website traffic', 'Google Ads', 'Success'],
                ['Dimas Pratama', 'Launch week teaser', 'TikTok', 'Failed'],
                ['Rina Kartika', 'Podcast episode promo', 'YouTube', 'Success'],
            ])->map(fn (array $row): array => [['name' => $row[0], 'sub' => 'Campaign owner'], $row[1], $row[2], ['badge' => $row[3]]])->all(),
            'sources' => ['Google' => 79, 'YouTube' => 55, 'Facebook' => 48, 'Instagram' => 48],
        ];
    }
}
