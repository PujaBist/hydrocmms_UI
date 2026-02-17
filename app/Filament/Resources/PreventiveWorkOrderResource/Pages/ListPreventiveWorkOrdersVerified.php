<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListPreventiveWorkOrdersVerified extends ListPreventiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Preventive Work Orders';
    protected static ?string $navigationLabel = 'Verified';
    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 4;
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'verified');
    }
}
