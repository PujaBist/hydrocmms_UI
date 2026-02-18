<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WorkOrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Dummy data for work order monitoring
        $preventiveOpen = 14;
        $preventiveClosed = 3;
        $correctiveOpen = 0;
        $correctiveClosed = 1;

        return [
            Stat::make('Preventive Open', $preventiveOpen)
                ->color('info'),

            Stat::make('Preventive Closed', $preventiveClosed)
                ->color('success'),

            Stat::make('Corrective Open', $correctiveOpen)
                ->color('warning'),

            Stat::make('Corrective Closed', $correctiveClosed)
                ->color('success'),
        ];
    }
}
