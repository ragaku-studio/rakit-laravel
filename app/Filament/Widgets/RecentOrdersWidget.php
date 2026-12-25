<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class RecentOrdersWidget extends Widget
{
    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.recent-orders-widget';

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'xl' => 7,
    ];

    public string $statusFilter = 'all';

    public function setStatusFilter(string $status): void
    {
        if (in_array($status, ['all', 'delivered', 'pending', 'canceled'], true)) {
            $this->statusFilter = $status;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $orders = [
            [
                'product' => 'MacBook Pro 13"',
                'variant' => '2 Variants',
                'category' => 'Laptop',
                'price' => '$2,399.00',
                'status' => 'delivered',
                'status_label' => 'Delivered',
                'initials' => 'MP',
            ],
            [
                'product' => 'Apple Watch Ultra',
                'variant' => '1 Variant',
                'category' => 'Watch',
                'price' => '$879.00',
                'status' => 'pending',
                'status_label' => 'Pending',
                'initials' => 'AW',
            ],
            [
                'product' => 'iPhone 15 Pro Max',
                'variant' => '2 Variants',
                'category' => 'SmartPhone',
                'price' => '$1,869.00',
                'status' => 'delivered',
                'status_label' => 'Delivered',
                'initials' => 'IP',
            ],
            [
                'product' => 'iPad Pro 3rd Gen',
                'variant' => '2 Variants',
                'category' => 'Electronics',
                'price' => '$1,699.00',
                'status' => 'canceled',
                'status_label' => 'Canceled',
                'initials' => 'ID',
            ],
            [
                'product' => 'AirPods Pro 2nd Gen',
                'variant' => '1 Variant',
                'category' => 'Accessories',
                'price' => '$240.00',
                'status' => 'delivered',
                'status_label' => 'Delivered',
                'initials' => 'AP',
            ],
        ];

        if ($this->statusFilter !== 'all') {
            $orders = array_values(array_filter(
                $orders,
                fn (array $order): bool => $order['status'] === $this->statusFilter,
            ));
        }

        return [
            'orders' => $orders,
            'statusFilter' => $this->statusFilter,
        ];
    }
}
