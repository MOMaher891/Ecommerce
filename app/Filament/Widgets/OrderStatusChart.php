<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    public function getHeading(): string
    {
        return __('Orders by Status');
    }

    public function getDescription(): ?string
    {
        return __('Live distribution across order fulfillment stages');
    }

    protected function getData(): array
    {
        $pending = Order::where('status', Order::STATUS_PENDING)->count();
        $confirmed = Order::where('status', Order::STATUS_CONFIRMED)->count();
        $shipped = Order::where('status', Order::STATUS_SHIPPED)->count();
        $delivered = Order::where('status', Order::STATUS_DELIVERED)->count();
        $cancelled = Order::where('status', Order::STATUS_CANCELLED)->count();

        return [
            'datasets' => [
                [
                    'label' => __('Orders Count'),
                    'data' => [$pending, $confirmed, $shipped, $delivered, $cancelled],
                    'backgroundColor' => [
                        '#f59e0b', // Pending (Amber)
                        '#3b82f6', // Confirmed (Blue)
                        '#8b5cf6', // Shipped (Purple)
                        '#10b981', // Delivered (Emerald)
                        '#ef4444', // Cancelled (Red)
                    ],
                ],
            ],
            'labels' => [
                __('Pending Review'),
                __('Confirmed / In Preparation'),
                __('Out for Delivery / Shipped'),
                __('Delivered to Client'),
                __('Cancelled & Voided'),
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
