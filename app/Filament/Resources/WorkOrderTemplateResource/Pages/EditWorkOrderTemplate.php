<?php

namespace App\Filament\Resources\WorkOrderTemplateResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\WorkOrderTemplateResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditWorkOrderTemplate extends EditRecord
{
    protected static string $resource = WorkOrderTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ensure location_id is set and not null
        if (empty($data['location_id'])) {
            Notification::make()
                ->title('Error')
                ->body('Please select a sublocation for the work order template.')
                ->danger()
                ->send();
            $this->halt();
        }
        
        // Ensure asset_id is set and not null
        if (empty($data['asset_id'])) {
            Notification::make()
                ->title('Error')
                ->body('Please select an asset for the work order template.')
                ->danger()
                ->send();
            $this->halt();
        }
        
        return $data;
    }
}
