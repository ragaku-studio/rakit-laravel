<?php

namespace App\Filament\Pages\Dashboards;

class Hr extends DashboardPage
{
    protected static ?int $navigationSort = 8;

    protected static ?string $slug = 'hr';

    protected static ?string $title = 'HR';

    protected string $view = 'filament.pages.hr';

    /**
     * Demo data until real models exist.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [['Total Employee', '1,248', '+3.2%'], ['Active Employee', '1,152', '+9.2%'], ['On Leave', '96', '-1.8%'], ['Total Payroll', '$244.8K', '-4.0%']],
            'attendance' => ['01:00 PM' => [1, 0, 0, 1, 0, 1, 1], '12:00 PM' => [3, 3, 3, 3, 2, 1, 2], '11:00 AM' => [1, 4, 1, 2, 2, 4, 3], '10:00 AM' => [3, 2, 0, 4, 2, 4, 5], '09:00 AM' => [5, 5, 5, 3, 3, 5, 5]],
            'departments' => [['label' => 'Engineering', 'value' => 599, 'class' => 'bg-violet-400'], ['label' => 'Marketing', 'value' => 275, 'class' => 'bg-sky-400'], ['label' => 'Sales', 'value' => 137, 'class' => 'bg-rose-300'], ['label' => 'Human Resources', 'value' => 112, 'class' => 'bg-pink-300'], ['label' => 'Finance', 'value' => 62, 'class' => 'bg-slate-400'], ['label' => 'Others', 'value' => 63, 'class' => 'bg-gray-300']],
            'meetings' => [
                19 => [['Weekly Kickoff', '09:00 - 10:00']],
                20 => [],
                21 => [['Product Team Sync', '10:00 - 12:00'], ['Interview: Frontend Developer', '13:00 - 14:00']],
                22 => [['Design Review', '14:00 - 15:00']],
                23 => [['Townhall', '16:00 - 17:00']],
                24 => [],
                25 => [],
            ],
            'growth' => [210, 180, 240, 280, 480, 290, 390],
            'employees' => collect([
                ['Andi Wijaya', 'Engineering', 'Senior Developer', 'Active', '28 Feb 2020'], ['Citra Lestari', 'Engineering', 'Junior Developer', 'Onboarding', '28 Jan 2026'], ['Eko Nugroho', 'Human Resources', 'HR Specialist', 'On Leave', '5 Jan 2021'], ['Fitri Handayani', 'Engineering', 'Senior Developer', 'Active', '12 Dec 2024'], ['Galih Ramadhan', 'Sales', 'Account Executive', 'On Leave', '25 Nov 2020'],
            ])->map(fn (array $row): array => [['name' => $row[0], 'sub' => str($row[0])->slug('.').'@example.com'], $row[1], $row[2], ['badge' => $row[3]], $row[4]])->all(),
        ];
    }
}
