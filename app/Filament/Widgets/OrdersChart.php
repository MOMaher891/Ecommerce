<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    public function getHeading(): string
    {
        return __('Daily Sales & Revenue');
    }

    public function getDescription(): ?string
    {
        return __('Real daily revenue for the past 7 days (EGP)');
    }

    protected function getData(): array
    {
        $days = [];
        $revenue = [];

        for ($i = 6; $i >= 0; $i--) {
            $carbon = now()->subDays($i);
            $date = $carbon->toDateString();

            $days[] = app()->getLocale() === 'ar'
                ? $carbon->translatedFormat('D d M')
                : $carbon->format('D, M d');

            $revenue[] = (float) Order::whereDate('created_at', $date)
                ->where('status', '!=', Order::STATUS_CANCELLED)
                ->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => __('Revenue (EGP)'),
                    'data' => $revenue,
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $days,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
