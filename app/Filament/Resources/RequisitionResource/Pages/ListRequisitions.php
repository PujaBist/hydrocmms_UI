<?php

namespace App\Filament\Resources\RequisitionResource\Pages;

use App\Filament\Resources\RequisitionResource;
use App\Models\Requisition;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequisitions extends ListRecords
{
    use HasExportAction;

    protected static string $resource = RequisitionResource::class;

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
            'columns' => ['id', 'requisition_number', 'requestedBy.display_name', 'status', 'description', 'created_at'],
            'headers' => ['ID', 'REQUISITION #', 'REQUESTED BY', 'STATUS', 'DESCRIPTION', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.requisitions-pdf';
    }

    public function getExportData()
    {
        return Requisition::with('requestedBy')->latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'requisitions-list';
    }

    public function getExportTitle(): string
    {
        return 'Requisitions Information';
    }
}
