<?php

namespace App\Filament\Resources\ShiftRequirementResource\Pages;

use App\Filament\Resources\ShiftRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditShiftRequirement extends EditRecord
{
    protected static string $resource = ShiftRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
