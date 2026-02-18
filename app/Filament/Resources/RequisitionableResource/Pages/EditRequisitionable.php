<?php

namespace App\Filament\Resources\RequisitionableResource\Pages;

use App\Filament\Resources\RequisitionableResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRequisitionable extends EditRecord
{
    protected static string $resource = RequisitionableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
