<?php

namespace App\Filament\Resources\WorkOrderTemplateResource\Pages;

use App\Filament\Resources\WorkOrderTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;

class CreateWorkOrderTemplate extends CreateRecord
{
    protected static string $resource = WorkOrderTemplateResource::class;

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
