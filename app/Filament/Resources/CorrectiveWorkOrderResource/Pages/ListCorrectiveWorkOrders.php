<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCorrectiveWorkOrders extends ListRecords
{
    protected static string $resource = CorrectiveWorkOrderResource::class;

    // This is a view-only listing — no header actions (create) shown.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
