<?php

namespace App\Filament\Pages\Indonesia;

use App\Filament\Support\Ppn;

class Invoice extends IndonesiaPage
{
    private const MAX_ITEMS = 30;

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'indonesia/invoice';

    protected static ?string $title = 'Invoice PPN';

    protected string $view = 'filament.pages.indonesia.invoice';

    /** @var array<int, array{name: string, qty: int|string, price: int|string}> */
    public array $items = [
        ['name' => 'Desain identitas brand', 'qty' => 1, 'price' => 7_500_000],
        ['name' => 'Website company profile', 'qty' => 1, 'price' => 12_000_000],
        ['name' => 'Kelola media sosial (bulan)', 'qty' => 3, 'price' => 3_500_000],
    ];

    public bool $luxury = false;

    public function addItem(): void
    {
        if (count($this->items) < self::MAX_ITEMS) {
            $this->items[] = ['name' => '', 'qty' => 1, 'price' => 0];
        }
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);

        $this->items = array_values($this->items);
    }

    /**
     * Line amount, treating blank or negative input as zero.
     */
    public function lineTotal(int $index): int
    {
        $item = $this->items[$index] ?? [];

        return min(max((int) ($item['qty'] ?? 0), 0), 100_000) * min(max((int) ($item['price'] ?? 0), 0), 10_000_000_000);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $subtotal = array_sum(array_map($this->lineTotal(...), array_keys($this->items)));

        return ['subtotal' => $subtotal, ...Ppn::calculate($subtotal, $this->luxury)];
    }
}
