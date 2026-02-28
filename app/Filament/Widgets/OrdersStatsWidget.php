<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrdersStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Orders', Order::count())
                ->description('All time')
                ->url(OrderResource::getUrl('index')),
            Stat::make('Pending', Order::where('status', 'pending')->count())
                ->description('Awaiting payment')
                ->color('warning'),
            Stat::make('Paid', Order::where('status', 'paid')->count())
                ->description('Payment completed')
                ->color('success'),
        ];
    }
}
