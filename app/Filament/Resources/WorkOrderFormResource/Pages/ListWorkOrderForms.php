<?php

namespace App\Filament\Resources\WorkOrderFormResource\Pages;

use App\Filament\Resources\WorkOrderFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorkOrderForms extends ListRecords
{
    protected static string $resource = WorkOrderFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
