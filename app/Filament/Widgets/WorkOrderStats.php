<?php

namespace App\Filament\Widgets;

use App\Models\PreventiveWorkOrder;
use App\Models\CorrectiveWorkOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WorkOrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Fetch real data from database
        $totalPreventive = PreventiveWorkOrder::count();
        $totalCorrective = CorrectiveWorkOrder::count();

        return [
            Stat::make('Preventive Work Orders', $totalPreventive)
                ->color('info'),

            Stat::make('Corrective Work Orders', $totalCorrective)
                ->color('warning'),
        ];
    }
}
