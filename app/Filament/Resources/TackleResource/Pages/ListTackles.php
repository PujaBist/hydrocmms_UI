<?php

namespace App\Filament\Resources\TackleResource\Pages;

use App\Filament\Resources\TackleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTackles extends ListRecords
{
    protected static string $resource = TackleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
