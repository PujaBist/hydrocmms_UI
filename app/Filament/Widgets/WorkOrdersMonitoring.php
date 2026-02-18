<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class WorkOrdersMonitoring extends ChartWidget
{
    protected static ?string $heading = 'Work Orders Monitoring';

    protected static string $color = 'primary';

    protected function getData(): array
    {
        // Dummy data for weekly monitoring chart
        $labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $preventiveOpened = [2, 3, 2, 4, 1, 3, 2];
        $preventiveClosed = [1, 0, 1, 0, 1, 0, 0];
        $correctiveOpened = [0, 1, 0, 2, 1, 0, 1];
        $correctiveClosed = [0, 0, 0, 1, 0, 0, 0];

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
