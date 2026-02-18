<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ListPreventiveWorkOrders extends ListRecords
{
    protected static string $resource = PreventiveWorkOrderResource::class;

    // Remove the "New Preventive Work Order" header button
    protected function getHeaderActions(): array
    {
        return []; // no create action
    }

    // Show preventive work orders scheduled for today or earlier that are not closed
    protected function getTableQuery(): Builder
    {
        $endOfToday = Carbon::today()->endOfDay();

        return parent::getTableQuery()
            ->where('schedule_start_date', '<=', $endOfToday)
            ->whereNotIn('status', ['closed', 'completed']);
    }
}
