<?php

namespace App\Filament\Resources\RequisitionableResource\Pages;

use App\Filament\Resources\RequisitionableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequisitionables extends ListRecords
{
    protected static string $resource = RequisitionableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
