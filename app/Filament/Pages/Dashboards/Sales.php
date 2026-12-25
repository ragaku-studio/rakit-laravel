<?php

namespace App\Filament\Pages\Dashboards;

class Sales extends DashboardPage
{
    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'sales';

    protected static ?string $title = 'Sales';

    protected string $view = 'filament.pages.sales';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [
                ['Total Revenue', '$10,590', '+32%', 'text-emerald-500'], ['Total Sales', '1,320', '+18%', 'text-violet-500'], ['Conversion Rate', '4.38%', '+4%', 'text-sky-500'], ['Refund Rate', '1.2%', '-6%', 'text-rose-500'],
            ],
            'ranges' => [
                'daily' => ['x' => ['00:00', '01:00', '02:00', '03:00', '04:00', '05:00', '06:00', '07:00'], 'a' => [17, 18, 20, 16, 22, 20, 37, 35], 'b' => [19, 23, 28, 30, 25, 25, 31, 28]],
                'weekly' => ['x' => ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'], 'a' => [21, 18, 26, 31, 28, 34, 38], 'b' => [15, 14, 22, 24, 27, 25, 29]],
                'monthly' => ['x' => self::MONTHS, 'a' => [14, 17, 19, 22, 21, 26, 29, 27, 31, 34, 38, 36], 'b' => [18, 16, 20, 19, 23, 24, 22, 26, 25, 28, 27, 30]],
            ],
            'channels' => [['Website', 35, '+5.2%'], ['Email', 25, '-2.8%'], ['Social Media', 59, '+4.5%']],
            'countries' => [['Indonesia', '$20,594', 79], ['Singapore', '$15,230', 68], ['Malaysia', '$11,450', 52], ['Australia', '$8,120', 41]],
            'products' => collect([
                ['Classic Denim Jacket', '3 Sizes', 'Jacket', 500, '$89.99', 100, 'In Stock'], ['Slim Fit Chinos', '4 Colors', 'Pants', 300, '$49.99', 80, 'In Stock'], ['Organic Cotton T-Shirt', '5 Colors', 'T-Shirt', 220, '$25.00', 30, 'Low Stock'], ['Leather Ankle Boots', '6 Sizes', 'Footwear', 875, '$120.00', 20, 'Low Stock'], ['Wool Blend Scarf', '2 Colors', 'Accessory', 359, '$35.50', 200, 'In Stock'],
            ])->map(fn (array $row): array => [['name' => $row[0], 'sub' => $row[1]], $row[2], $row[3], $row[4], $row[5], ['badge' => $row[6]]])->all(),
        ];
    }
}
