<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCorrectiveWorkOrder extends EditRecord
{
    protected static string $resource = CorrectiveWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
