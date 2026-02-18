<?php

namespace App\Filament\Widgets;

use App\Models\PreventiveWorkOrder;
use App\Models\CorrectiveWorkOrder;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class WorkOrdersMonitoring extends ChartWidget
{
    protected static ?string $heading = 'Work Orders Monitoring';

    protected static string $color = 'primary';

    protected function getData(): array
    {
        // Build labels dynamically so they match the actual dates being queried
        $labels = [];
        
        // Get data for the past 7 days
        $preventiveOpened = [];
        $preventiveClosed = [];
        $correctiveOpened = [];
        $correctiveClosed = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->startOfDay();
            $labels[] = $date->format('D'); // label matches the actual date being counted
            $nextDate = $date->copy()->endOfDay();
            
            // Preventive Work Orders created on this day
            $preventiveOpened[] = PreventiveWorkOrder::whereBetween('created_at', [$date, $nextDate])->count();
            
            // Preventive Work Orders completed on this day
            $preventiveClosed[] = PreventiveWorkOrder::whereIn('status', ['completed', 'closed'])
                ->whereBetween('updated_at', [$date, $nextDate])->count();
            
            // Corrective Work Orders created on this day
            $correctiveOpened[] = CorrectiveWorkOrder::whereBetween('created_at', [$date, $nextDate])->count();
            
            // Corrective Work Orders completed on this day
            $correctiveClosed[] = CorrectiveWorkOrder::whereIn('status', ['completed', 'closed'])
                ->whereBetween('updated_at', [$date, $nextDate])->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Preventive Opened',
                    'data' => $preventiveOpened,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                ],
                [
                    'label' => 'Preventive Closed',
                    'data' => $preventiveClosed,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Corrective Opened',
                    'data' => $correctiveOpened,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
                [
                    'label' => 'Corrective Closed',
                    'data' => $correctiveClosed,
                    'borderColor' => '#fbbf24',
                    'backgroundColor' => 'rgba(251, 191, 36, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
