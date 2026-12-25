<?php

namespace App\Filament\Pages\Indonesia;

class Checkout extends IndonesiaPage
{
    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'indonesia/pembayaran';

    protected static ?string $title = 'Pembayaran';

    protected string $view = 'filament.pages.indonesia.pembayaran';

    /**
     * Demo channels and fees only; no payment gateway is called.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'amount' => 1_500_000,
            'channels' => [
                'qris' => ['name' => 'QRIS', 'group' => 'QRIS', 'fee' => 11_250, 'number' => null],
                'bca' => ['name' => 'BCA Virtual Account', 'group' => 'Transfer Bank', 'fee' => 5_500, 'number' => '0000 0000 0000 0001'],
                'bri' => ['name' => 'BRI Virtual Account', 'group' => 'Transfer Bank', 'fee' => 4_250, 'number' => '0000 0000 0000 0002'],
                'mandiri' => ['name' => 'Mandiri Virtual Account', 'group' => 'Transfer Bank', 'fee' => 4_250, 'number' => '0000 0000 0000 0003'],
                'alfamart' => ['name' => 'Alfamart', 'group' => 'Gerai', 'fee' => 3_500, 'number' => 'CONTOH-0004'],
            ],
        ];
    }
}
