<?php

namespace App\Filament\Pages\Indonesia;

class ProvinceMap extends IndonesiaPage
{
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'indonesia/peta';

    protected static ?string $title = 'Peta Provinsi';

    protected string $view = 'filament.pages.indonesia.peta';

    /**
     * Demo sales per province in orders. Boundaries follow the 33-province Natural Earth data.
     */
    private const ORDERS = [
        'ID-AC' => ['Aceh', 214], 'ID-SU' => ['Sumatera Utara', 892], 'ID-SB' => ['Sumatera Barat', 341],
        'ID-RI' => ['Riau', 388], 'ID-KR' => ['Kepulauan Riau', 276], 'ID-JA' => ['Jambi', 158],
        'ID-BE' => ['Bengkulu', 87], 'ID-SS' => ['Sumatera Selatan', 402], 'ID-BB' => ['Kepulauan Bangka Belitung', 96],
        'ID-LA' => ['Lampung', 365], 'ID-BT' => ['Banten', 1105], 'ID-JK' => ['DKI Jakarta', 3240],
        'ID-JB' => ['Jawa Barat', 2870], 'ID-JT' => ['Jawa Tengah', 1690], 'ID-YO' => ['DI Yogyakarta', 754],
        'ID-JI' => ['Jawa Timur', 2115], 'ID-BA' => ['Bali', 968], 'ID-NB' => ['Nusa Tenggara Barat', 187],
        'ID-NT' => ['Nusa Tenggara Timur', 122], 'ID-KB' => ['Kalimantan Barat', 231], 'ID-KT' => ['Kalimantan Tengah', 134],
        'ID-KS' => ['Kalimantan Selatan', 268], 'ID-KI' => ['Kalimantan Timur', 455], 'ID-SA' => ['Sulawesi Utara', 176],
        'ID-GO' => ['Gorontalo', 61], 'ID-ST' => ['Sulawesi Tengah', 118], 'ID-SR' => ['Sulawesi Barat', 49],
        'ID-SN' => ['Sulawesi Selatan', 612], 'ID-SG' => ['Sulawesi Tenggara', 104], 'ID-MA' => ['Maluku', 83],
        'ID-MU' => ['Maluku Utara', 58], 'ID-PB' => ['Papua Barat', 66], 'ID-PA' => ['Papua', 142],
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $total = array_sum(array_column(self::ORDERS, 1));

        $provinces = collect(self::ORDERS)
            ->map(fn (array $row, string $code): array => [
                'code' => $code,
                'name' => $row[0],
                'orders' => $row[1],
                'revenue' => $row[1] * 285_000,
                'share' => round($row[1] / $total * 100, 1),
                'level' => match (true) {
                    $row[1] >= 2000 => 4,
                    $row[1] >= 700 => 3,
                    $row[1] >= 300 => 2,
                    $row[1] >= 120 => 1,
                    default => 0,
                },
            ])
            ->sortByDesc('orders')
            ->values()
            ->map(fn (array $province, int $index): array => [...$province, 'rank' => $index + 1]);

        return [
            'provinces' => $provinces->keyBy('code')->all(),
            'totalOrders' => $total,
            'totalRevenue' => $total * 285_000,
        ];
    }
}
