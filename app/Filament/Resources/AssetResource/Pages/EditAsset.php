<?php

namespace App\Filament\Resources\AssetResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\AssetResource;
use Filament\Resources\Pages\EditRecord;

class EditAsset extends EditRecord
{
    protected static string $resource = AssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
