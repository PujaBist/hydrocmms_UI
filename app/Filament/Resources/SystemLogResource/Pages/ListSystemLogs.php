<?php

namespace App\Filament\Resources\SystemLogResource\Pages;

use App\Filament\Resources\SystemLogResource;
use App\Models\SystemLog;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSystemLogs extends ListRecords
{
    use HasExportAction;

    protected static string $resource = SystemLogResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];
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
            'columns' => ['id', 'asset.asset_name', 'template.name', 'createdBy.display_name', 'timestamp'],
            'headers' => ['ID', 'ASSET', 'TEMPLATE', 'CREATED BY', 'TIMESTAMP'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.system-logs-pdf';
    }

    public function getExportData()
    {
        return SystemLog::with(['asset', 'template', 'createdBy'])->latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'system-logs';
    }

    public function getExportTitle(): string
    {
        return 'System Logs';
    }
}
