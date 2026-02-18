<?php

namespace App\Filament\Resources\SpareResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\SpareResource;
use Filament\Resources\Pages\EditRecord;

class EditSpare extends EditRecord
{
    protected static string $resource = SpareResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
