<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\EgyptianLocations;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $totalRevenue = (float) Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total');

        $activeOrdersCount = Order::where('status', '!=', Order::STATUS_CANCELLED)->count();
        $avgOrderValue = $activeOrdersCount > 0 ? $totalRevenue / $activeOrdersCount : 0.0;

        $totalOrdersCount = Order::count();
        $confirmedOrdersCount = Order::whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_SHIPPED])->count();
        $deliveredOrdersCount = Order::where('status', Order::STATUS_DELIVERED)->count();

        $lowStockProducts = Product::where('stock_quantity', '<=', 5)->count();
        $lowStockVariants = ProductVariant::where('stock_quantity', '<=', 5)->count();
        $totalLowStock = $lowStockProducts + $lowStockVariants;

        $totalCustomers = User::where('role', 'customer')->count();
        $recentCustomers = User::where('role', 'customer')->where('created_at', '>=', now()->subDays(7))->count();

        // 100% Real 7-day sparklines from actual database records
        $revenueTrend = [];
        $ordersTrend = [];
        $clientsTrend = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();

            $revenueTrend[] = (float) Order::whereDate('created_at', $date)
                ->where('status', '!=', Order::STATUS_CANCELLED)
                ->sum('total');

            $ordersTrend[] = Order::whereDate('created_at', $date)->count();

            $clientsTrend[] = User::where('role', 'customer')
                ->whereDate('created_at', $date)
                ->count();
        }

        return [
            Stat::make(__('Total Revenue'), EgyptianLocations::currency($totalRevenue))
                ->description(__('Avg. order: :amount', ['amount' => EgyptianLocations::currency($avgOrderValue)]))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart($revenueTrend),

            Stat::make(__('Total Orders'), $totalOrdersCount)
                ->description(__(':delivered delivered • :active in progress', [
                    'delivered' => $deliveredOrdersCount,
                    'active' => $confirmedOrdersCount,
                ]))
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary')
                ->chart($ordersTrend),

            Stat::make(__('Total Customers'), $totalCustomers)
                ->description(__(':count new clients this week', ['count' => $recentCustomers]))
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info')
                ->chart($clientsTrend),

            Stat::make(__('Low Stock Alerts'), $totalLowStock)
                ->description($totalLowStock > 0
                    ? __(':count items need restocking', ['count' => $totalLowStock])
                    : __('Optimal inventory levels'))
                ->descriptionIcon($totalLowStock > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($totalLowStock > 0 ? 'danger' : 'success'),
        ];
    }
}
