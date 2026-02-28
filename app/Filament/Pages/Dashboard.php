<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LatestOrdersWidget;
use App\Filament\Widgets\OrderRevenueWidget;
use App\Filament\Widgets\OrdersChartWidget;
use App\Filament\Widgets\OrdersStatsWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    public function getHeading(): string
    {
        return '';
    }

    public function getSubheading(): ?string
    {
        return null;
    }

    public function getWidgets(): array
    {
        return [
            OrdersStatsWidget::class,
            OrderRevenueWidget::class,
            LatestOrdersWidget::class,
            OrdersChartWidget::class,
        ];
    }
}
