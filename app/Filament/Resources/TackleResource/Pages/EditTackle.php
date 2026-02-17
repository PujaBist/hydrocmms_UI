<?php

namespace App\Filament\Resources\TackleResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\TackleResource;
use Filament\Resources\Pages\EditRecord;

class EditTackle extends EditRecord
{
    protected static string $resource = TackleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
