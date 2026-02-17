<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use Illuminate\Database\Eloquent\Builder;

class ListCorrectiveWorkOrdersOpen extends ListCorrectiveWorkOrders
{
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $navigationParentItem = 'Corrective Work Orders';
    protected static ?string $navigationLabel = 'Open';
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int $navigationSort = 1;
    protected static string $resource = CorrectiveWorkOrderResource::class;

    protected function getTableQuery(): ?Builder
    {
        return parent::getTableQuery()?->where('status', 'open');
    }
}
