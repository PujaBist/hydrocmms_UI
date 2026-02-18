<?php

namespace App\Filament\Resources\GlobalCOnfigurationResource\Pages;

use App\Filament\Resources\GlobalCOnfigurationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGlobalCOnfigurations extends ListRecords
{
    protected static string $resource = GlobalCOnfigurationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
