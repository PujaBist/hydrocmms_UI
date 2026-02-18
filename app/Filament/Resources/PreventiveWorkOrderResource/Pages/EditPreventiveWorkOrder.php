<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPreventiveWorkOrder extends EditRecord
{
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
