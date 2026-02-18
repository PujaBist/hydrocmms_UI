<?php

namespace App\Filament\Resources\ReceiptResource\Pages;

use App\Filament\Resources\ReceiptResource;
use App\Models\Receipt;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReceipts extends ListRecords
{
    use HasExportAction;

    protected static string $resource = ReceiptResource::class;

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
            'columns' => ['id', 'receipt_number', 'payment_method', 'bank_name', 'cheque_number', 'status', 'bill_date', 'created_at'],
            'headers' => ['ID', 'RECEIPT #', 'PAYMENT METHOD', 'BANK NAME', 'CHEQUE #', 'STATUS', 'BILL DATE', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.receipts-pdf';
    }

    public function getExportData()
    {
        return Receipt::latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'receipts-list';
    }

    public function getExportTitle(): string
    {
        return 'Receipts Information';
    }
}
