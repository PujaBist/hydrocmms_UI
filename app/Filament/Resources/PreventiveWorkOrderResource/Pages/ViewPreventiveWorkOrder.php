<?php

namespace App\Filament\Resources\PreventiveWorkOrderResource\Pages;

use App\Filament\Resources\PreventiveWorkOrderResource;
use App\Services\PdfExportService;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\View as ViewComponent;
use Filament\Actions;

class ViewPreventiveWorkOrder extends ViewRecord
{
    protected static string $resource = PreventiveWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn() => $this->downloadPdf()),
        ];
    }

    public function downloadPdf()
    {
        $pdfService = new PdfExportService();
        return $pdfService->export(
            view('exports.preventive-work-order-pdf', ['workOrder' => $this->record])->render(),
            'preventive-work-order-' . $this->record->id
        );
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                ViewComponent::make('preventive-work-order-details')
                    ->viewData(fn ($record) => [
                        'workOrder' => $record,
                    ])
                    ->columnSpan('full'),
            ]);
    }
}
