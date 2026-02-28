<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderRevenueWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalRevenue = Order::where('status', 'paid')->sum('total');
        $monthlyRevenue = Order::where('status', 'paid')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total');
        $paidCount = Order::where('status', 'paid')->count();
        $avgOrderValue = $paidCount > 0 ? $totalRevenue / $paidCount : 0;

        return [
            Stat::make('Total Revenue', '₹' . number_format($totalRevenue, 2))
                ->description('From paid orders')
                ->color('success')
                ->url(OrderResource::getUrl('index')),
            Stat::make('Revenue This Month', '₹' . number_format($monthlyRevenue, 2))
                ->description(now()->format('F Y'))
                ->color('info'),
            Stat::make('Avg Order Value', '₹' . number_format($avgOrderValue, 2))
                ->description('Per paid order'),
        ];
    }
}
