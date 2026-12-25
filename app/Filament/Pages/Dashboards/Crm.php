<?php

namespace App\Filament\Pages\Dashboards;

class Crm extends DashboardPage
{
    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'crm';

    protected static ?string $title = 'CRM';

    protected string $view = 'filament.pages.crm';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [['Active Deal', '$120,369', '+20%'], ['Revenue Total', '$234,210', '+9.0%'], ['Closed Deals', '874', '-4.5%']],
            'periods' => [
                'monthly' => ['x' => self::MONTHS, 'a' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235], 'b' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140]],
                'quarterly' => ['x' => ['Q1', 'Q2', 'Q3', 'Q4'], 'a' => [180, 167, 202, 228], 'b' => [40, 45, 93, 137]],
                'annually' => ['x' => ['2022', '2023', '2024', '2025', '2026'], 'a' => [120, 148, 165, 188, 214], 'b' => [35, 52, 68, 84, 110]],
            ],
            'categories' => [['label' => 'Affiliate Program', 'value' => 2040, 'class' => 'text-primary-800', 'dot' => 'bg-primary-800'], ['label' => 'Direct Buy', 'value' => 1402, 'class' => 'text-primary-400', 'dot' => 'bg-primary-400'], ['label' => 'Adsense', 'value' => 510, 'class' => 'text-primary-200', 'dot' => 'bg-primary-200']],
            'schedule' => [['Mon, 11 Jan', '09:20', 'Business Analytics Review', 'Bahas data kuartal ini'], ['Fri, 15 Jan', '10:35', 'Sprint Planning', 'Susun prioritas sprint'], ['Mon, 18 Jan', '13:15', 'Customer Review Meeting', 'Insight dari klien']],
            'deals' => collect([
                ['DE124321', 'Andi Wijaya', 'Complete'], ['DE124322', 'Citra Lestari', 'Complete'], ['DE124323', 'Eko Nugroho', 'Pending'], ['DE124324', 'Fitri Handayani', 'Complete'], ['DE124325', 'Galih Ramadhan', 'Cancelled'],
            ])->map(fn (array $row): array => [$row[0], ['name' => $row[1], 'sub' => str($row[1])->slug('.').'@example.com'], 'Software License', '$1,850.34', '15 Dec 2026', ['badge' => $row[2]]])->all(),
        ];
    }
}
