<?php

namespace App\Filament\Resources\AssetResource\Pages;

use App\Filament\Resources\AssetResource;
use App\Models\Asset;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAssets extends ListRecords
{
    use HasExportAction;

    protected static string $resource = AssetResource::class;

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
            'columns' => ['id', 'asset_name', 'assetType.type_name', 'formatted_location', 'asset_condition', 'description', 'created_at'],
            'headers' => ['ID', 'ASSET NAME', 'TYPE', 'LOCATION', 'CONDITION', 'DESCRIPTION', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.assets-pdf';
    }

    public function getExportData()
    {
        return Asset::with(['assetType', 'location', 'location.parent'])->get()->map(function($item) {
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
        return 'assets-list';
    }

    public function getExportTitle(): string
    {
        return 'Assets Information';
    }
}
