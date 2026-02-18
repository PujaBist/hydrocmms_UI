<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPreventiveWorkOrders extends ListRecords
{
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
