<?php

namespace App\Filament\Resources\ShiftRequirementResource\Pages;

use App\Filament\Resources\ShiftRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListShiftRequirements extends ListRecords
{
    protected static string $resource = ShiftRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
