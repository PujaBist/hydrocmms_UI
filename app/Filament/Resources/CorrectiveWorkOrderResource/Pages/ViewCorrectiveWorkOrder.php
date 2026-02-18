<?php

namespace App\Filament\Resources\CorrectiveWorkOrderResource\Pages;

use App\Filament\Resources\CorrectiveWorkOrderResource;
use App\Services\PdfExportService;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\View as ViewComponent;
use Filament\Actions;

class ViewCorrectiveWorkOrder extends ViewRecord
{
    protected static string $resource = CorrectiveWorkOrderResource::class;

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
            view('exports.corrective-work-order-pdf', ['workOrder' => $this->record])->render(),
            'corrective-work-order-' . $this->record->id
        );
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                ViewComponent::make('corrective-work-order-details')
                    ->viewData(fn ($record) => [
                        'workOrder' => $record,
                        'selectedForms' => is_array($record->forms) ? $record->forms : [],
                    ])
                    ->columnSpan('full'),
            ]);
    }
}
