<?php

namespace App\Filament\Pages\Dashboards;

class Analytics extends DashboardPage
{
    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'analytics';

    protected static ?string $title = 'Analytics';

    protected string $view = 'filament.pages.analytics';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [['Unique Visitors', '24.7K', '+20%'], ['Total Pageviews', '55.9K', '+4%'], ['Bounce Rate', '54%', '-1.59%'], ['Visit Duration', '2m 56s', '+7%']],
            'ranges' => [
                '12m' => ['label' => '12 months', 'x' => self::MONTHS, 'y' => [8200, 9400, 11800, 10300, 12600, 9800, 11200, 14800, 13100, 12400, 17600, 15200]],
                '30d' => ['label' => '30 days', 'x' => range(1, 30), 'y' => [7200, 8100, 9400, 11200, 12500, 11800, 9600, 8400, 7900, 6500, 5800, 5200, 4100, 3900, 4300, 4800, 6200, 7400, 8900, 12400, 16800, 18500, 16200, 13100, 9800, 6200, 4800, 7600, 10500, 8200]],
                '7d' => ['label' => '7 days', 'x' => ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'], 'y' => [6200, 4800, 7600, 10500, 8200, 9100, 11400]],
            ],
            'channels' => ['Google' => '4.7K', 'Instagram' => '3.4K', 'Threads' => '2.9K', 'YouTube' => '1.5K'],
            'pages' => ['ragakustudio.test' => '4.7K', '/portfolio' => '3.4K', '/layanan' => '2.9K', '/kontak' => '1.5K'],
            'live' => [42, 34, 28, 28, 24, 31, 27, 34, 40, 35, 26, 33],
            'acquisition' => [
                ['name' => 'Direct', 'class' => 'bg-primary-700', 'values' => [48, 30, 62, 22, 36, 48, 48]],
                ['name' => 'Organic', 'class' => 'bg-primary-400', 'values' => [28, 30, 34, 14, 25, 28, 28]],
                ['name' => 'Referral', 'class' => 'bg-primary-200', 'values' => [28, 35, 18, 69, 24, 28, 28]],
            ],
            'devices' => [['label' => 'Desktop', 'value' => 45, 'class' => 'text-primary-800'], ['label' => 'Mobile', 'value' => 65, 'class' => 'text-primary-400'], ['label' => 'Tablet', 'value' => 25, 'class' => 'text-primary-200']],
            'countries' => [['Indonesia', 2379, 63], ['Singapore', 856, 23], ['Malaysia', 547, 14]],
            'orders' => [
                ['Company Profile', 'Website', 'Indonesia', '$12,499'],
                ['Brand Identity', 'Branding', 'Singapore', '$5,498'],
                ['Toko Online', 'Website', 'Indonesia', '$4,621'],
                ['LMS Portal', 'SaaS', 'Malaysia', '$13,843'],
                ['Social Media Kit', 'Design', 'Indonesia', '$1,377'],
            ],
        ];
    }
}
