<?php

namespace App\Filament\Resources\DamageReportResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\DamageReportResource;
use Filament\Resources\Pages\EditRecord;

class EditDamageReport extends EditRecord
{
    protected static string $resource = DamageReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
