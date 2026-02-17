<?php

namespace App\Filament\Resources\DepartmentResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\DepartmentResource;
use Filament\Resources\Pages\EditRecord;

class EditDepartment extends EditRecord
{
    protected static string $resource = DepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }
}
