<?php

namespace App\Filament\Resources\RequisitionResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\RequisitionResource;
use Filament\Resources\Pages\EditRecord;

class EditRequisition extends EditRecord
{
    protected static string $resource = RequisitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
