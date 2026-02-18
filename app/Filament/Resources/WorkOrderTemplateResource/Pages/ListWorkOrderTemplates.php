<?php

namespace App\Filament\Resources\WorkOrderTemplateResource\Pages;

use App\Filament\Resources\WorkOrderTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorkOrderTemplates extends ListRecords
{
    protected static string $resource = WorkOrderTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
