<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\Consumable;
use App\Models\PreventiveWorkOrder;
use App\Models\CorrectiveWorkOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Fetch real data from database
        $totalWorkOrders = PreventiveWorkOrder::count() + CorrectiveWorkOrder::count();
        $activeAssets = Asset::where('asset_condition', 'active')->count();
        $scrapAssets = Asset::where('asset_condition', 'scrap')->count();
        $totalConsumables = Consumable::count();
        $lowStockItems = Consumable::whereRaw('stock < min_stock')->count();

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
