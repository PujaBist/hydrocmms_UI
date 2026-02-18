<?php

namespace App\Filament\Resources\ReceiptResource\Pages;

use App\Filament\Resources\ReceiptResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateReceipt extends CreateRecord
{
    protected static string $resource = ReceiptResource::class;

    /**
     * Ensure `entry_by` is set to the currently authenticated user when
     * creating a receipt from Filament UI.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['entry_by'] = auth()->id();

        return $data;
    }
}
