<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListPreventiveWorkOrdersOpen extends ListPreventiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Preventive Work Orders';
    protected static ?string $navigationLabel = 'Open';
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 1;
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'open');
    }
}
