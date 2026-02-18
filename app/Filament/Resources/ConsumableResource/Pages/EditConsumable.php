<?php

namespace App\Filament\Resources\ConsumableResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\ConsumableResource;
use Filament\Resources\Pages\EditRecord;

class EditConsumable extends EditRecord
{
    protected static string $resource = ConsumableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
