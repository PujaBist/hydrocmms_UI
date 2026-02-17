<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Dummy data for dashboard
        $totalWorkOrders = 18;
        $activeAssets = 7;
        $scrapAssets = 2;
        $totalConsumables = 2;
        $lowStockItems = 1;

        return [
            Stat::make('Total Work Orders', $totalWorkOrders)
                ->description('All preventive & corrective work orders')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),

            Stat::make('Assets', "$activeAssets / $scrapAssets")
                ->description('Active / Scrap')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Total Consumables', $totalConsumables)
                ->description('In inventory')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),

            Stat::make('Low Stock Items', $lowStockItems)
                ->description('Below minimum threshold')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
