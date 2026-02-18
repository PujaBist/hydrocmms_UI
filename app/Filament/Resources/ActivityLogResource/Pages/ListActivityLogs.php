<?php

namespace App\Filament\Resources\ActivityLogResource\Pages;

use App\Filament\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    use HasExportAction;

    protected static string $resource = ActivityLogResource::class;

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
            'columns' => ['id', 'name', 'method', 'user.display_name', 'ip_address', 'created_at'],
            'headers' => ['ID', 'ACTION', 'METHOD', 'USER', 'IP ADDRESS', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.activity-logs-pdf';
    }

    public function getExportData()
    {
        return ActivityLog::with('user')->latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'activity-logs';
    }

    public function getExportTitle(): string
    {
        return 'Activity Logs';
    }
}
