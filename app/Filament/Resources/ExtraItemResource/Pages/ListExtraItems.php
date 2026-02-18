<?php

namespace App\Filament\Resources\ExtraItemResource\Pages;

use App\Filament\Resources\ExtraItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExtraItems extends ListRecords
{
    protected static string $resource = ExtraItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
