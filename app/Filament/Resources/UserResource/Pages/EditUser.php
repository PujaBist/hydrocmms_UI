<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
