<?php

namespace App\Filament\Resources\StoreReturnableResource\Pages;

use App\Filament\Resources\StoreReturnableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStoreReturnables extends ListRecords
{
    protected static string $resource = StoreReturnableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
