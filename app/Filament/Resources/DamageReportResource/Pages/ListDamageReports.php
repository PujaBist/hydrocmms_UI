<?php

namespace App\Filament\Resources\DamageReportResource\Pages;

use App\Filament\Resources\DamageReportResource;
use App\Models\DamageReport;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDamageReports extends ListRecords
{
    use HasExportAction;

    protected static string $resource = DamageReportResource::class;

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
            'columns' => ['id', 'report_number', 'reportedBy.display_name', 'status', 'description', 'created_at'],
            'headers' => ['ID', 'REPORT #', 'REPORTED BY', 'STATUS', 'DESCRIPTION', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.damage-reports-pdf';
    }

    public function getExportData()
    {
        return DamageReport::with('reportedBy')->latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'damage-reports-list';
    }

    public function getExportTitle(): string
    {
        return 'Damage Reports Information';
    }
}
