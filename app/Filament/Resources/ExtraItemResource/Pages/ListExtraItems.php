<?php

namespace App\Filament\Resources\ExtraItemResource\Pages;

use App\Filament\Resources\ExtraItemResource;
use App\Models\ExtraItem;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExtraItems extends ListRecords
{
    use HasExportAction;

    protected static string $resource = ExtraItemResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [
            Actions\CreateAction::make(),
        ];

        return $this->addExportAction($actions);
    }

    public function addExportAction(array $actions): array
    {
        return [
            ...$actions,
            Actions\Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn() => $this->downloadPdf()),
        ];
    }

    public function getExportConfig(): array
    {
        return [
            'columns' => ['id', 'name', 'inventory_code', 'formatted_location', 'stock', 'min_stock', 'description', 'created_at'],
            'headers' => ['ID', 'NAME', 'CODE', 'LOCATION', 'STOCK', 'MIN STOCK', 'DESCRIPTION', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.extra-items-pdf';
    }

    public function getExportData()
    {
        return ExtraItem::with(['location', 'location.parent'])->get()->map(function($item) {
            $item->formatted_location = $this->formatLocation($item->location);
            return $item;
        });
    }

    private function formatLocation($location)
    {
        if (!$location) {
            return '-';
        }

        if ($location->parent) {
            return $location->parent->location_name . ' > ' . $location->location_name;
        }

        return $location->location_name;
    }

    public function getExportFilename(): string
    {
        return 'extra-items-list';
    }

    public function getExportTitle(): string
    {
        return 'Extra Items Information';
    }
}
