<?php

namespace App\Filament\Resources\SpareResource\Pages;

use App\Filament\Resources\SpareResource;
use App\Models\Spare;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSpares extends ListRecords
{
    use HasExportAction;

    protected static string $resource = SpareResource::class;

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
            'columns' => ['id', 'name', 'inventory_code', 'maker', 'formatted_location', 'stock', 'min_stock', 'unit', 'created_at'],
            'headers' => ['ID', 'NAME', 'CODE', 'MAKER', 'LOCATION', 'STOCK', 'MIN STOCK', 'UNIT', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.spares-pdf';
    }

    public function getExportData()
    {
        return Spare::with(['location', 'location.parent'])->get()->map(function($item) {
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
        return 'spares-list';
    }

    public function getExportTitle(): string
    {
        return 'Spares Information';
    }
}
