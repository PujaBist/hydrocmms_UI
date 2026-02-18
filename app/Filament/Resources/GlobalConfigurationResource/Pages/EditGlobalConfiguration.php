<?php

namespace App\Filament\Resources\GlobalConfigurationResource\Pages;

use App\Filament\Resources\GlobalConfigurationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGlobalConfiguration extends EditRecord
{
    protected static string $resource = GlobalConfigurationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
