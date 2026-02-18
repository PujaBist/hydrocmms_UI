<?php

namespace App\Filament\Resources\StoreReturnResource\Pages;

use App\Filament\Resources\StoreReturnResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStoreReturns extends ListRecords
{
    protected static string $resource = StoreReturnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
