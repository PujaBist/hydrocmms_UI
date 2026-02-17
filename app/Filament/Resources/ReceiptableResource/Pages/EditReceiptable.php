<?php

namespace App\Filament\Resources\ReceiptableResource\Pages;

use App\Filament\Resources\ReceiptableResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReceiptable extends EditRecord
{
    protected static string $resource = ReceiptableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
