<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePreventiveWorkOrder extends CreateRecord
{
    protected static string $resource = PreventiveWorkOrderResource::class;

    /**
     * Ensure required server-side defaults are present before creating the model.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // scheduled_by must be set (db FK). Prefer the submitted value, otherwise use current user.
        if (empty($data['scheduled_by'])) {
            $data['scheduled_by'] = auth()->id() ?: 1;
        }

        return $data;
    }
}
