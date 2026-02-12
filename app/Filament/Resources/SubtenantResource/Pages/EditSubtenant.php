<?php

namespace App\Filament\Resources\SubtenantResource\Pages;

use App\Filament\Resources\SubtenantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubtenant extends EditRecord
{
    protected static string $resource = SubtenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
