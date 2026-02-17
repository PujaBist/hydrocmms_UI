<?php

namespace App\Filament\Resources\StoreReturnResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\StoreReturnResource;
use Filament\Resources\Pages\EditRecord;

class EditStoreReturn extends EditRecord
{
    protected static string $resource = StoreReturnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
