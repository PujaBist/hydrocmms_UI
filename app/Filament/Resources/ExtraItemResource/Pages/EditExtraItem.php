<?php

namespace App\Filament\Resources\ExtraItemResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\ExtraItemResource;
use Filament\Resources\Pages\EditRecord;

class EditExtraItem extends EditRecord
{
    protected static string $resource = ExtraItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
