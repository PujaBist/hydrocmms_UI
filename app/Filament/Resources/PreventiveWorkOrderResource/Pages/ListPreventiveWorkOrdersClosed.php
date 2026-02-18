<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListPreventiveWorkOrdersClosed extends ListPreventiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Preventive Work Orders';
    protected static ?string $navigationLabel = 'Closed';
    protected static ?string $navigationIcon = 'heroicon-o-archive';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 3;
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'closed');
    }
}
