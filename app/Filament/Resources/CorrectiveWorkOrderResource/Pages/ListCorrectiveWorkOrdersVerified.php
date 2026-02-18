<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListCorrectiveWorkOrdersVerified extends ListCorrectiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Corrective Work Orders';
    protected static ?string $navigationLabel = 'Verified';
    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 3;
    protected static string $resource = CorrectiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'verified');
    }
}
