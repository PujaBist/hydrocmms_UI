<?php

namespace App\Filament\Resources\SubtenantResource\Pages;

use App\Filament\Resources\SubtenantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubtenants extends ListRecords
{
    protected static string $resource = SubtenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
