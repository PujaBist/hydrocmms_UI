<?php

namespace App\Filament\Resources\DamageReportResource\Pages;

use App\Filament\Resources\DamageReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDamageReport extends CreateRecord
{
    protected static string $resource = DamageReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['reported_by_id'] = auth()->id();

        return $data;
    }
}
