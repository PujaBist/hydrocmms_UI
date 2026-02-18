<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListCorrectiveWorkOrdersClosed extends ListCorrectiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Corrective Work Orders';
    protected static ?string $navigationLabel = 'Closed';
    protected static ?string $navigationIcon = 'heroicon-o-archive';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 2;
    protected static string $resource = CorrectiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'closed');
    }
}
