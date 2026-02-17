<?php

namespace App\Filament\Resources\WorkOrderFormResource\Pages;

use App\Filament\Resources\WorkOrderFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorkOrderForm extends EditRecord
{
    protected static string $resource = WorkOrderFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
