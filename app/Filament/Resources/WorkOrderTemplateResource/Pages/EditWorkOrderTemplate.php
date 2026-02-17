<?php

namespace App\Filament\Resources\WorkOrderTemplateResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\WorkOrderTemplateResource;
use Filament\Resources\Pages\EditRecord;

class EditWorkOrderTemplate extends EditRecord
{
    protected static string $resource = WorkOrderTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
