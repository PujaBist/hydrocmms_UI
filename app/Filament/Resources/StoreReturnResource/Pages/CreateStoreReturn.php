<?php

namespace App\Filament\Resources\StoreReturnResource\Pages;

use App\Filament\Resources\StoreReturnResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStoreReturn extends CreateRecord
{
    protected static string $resource = StoreReturnResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['returned_by_id'] = auth()->id();

        return $data;
    }
}
