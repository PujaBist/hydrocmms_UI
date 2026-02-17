<?php

namespace App\Filament\Resources\ReceiptableResource\Pages;

use App\Filament\Resources\ReceiptableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReceiptables extends ListRecords
{
    protected static string $resource = ReceiptableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
