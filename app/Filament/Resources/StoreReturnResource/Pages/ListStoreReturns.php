<?php

namespace App\Filament\Resources\StoreReturnResource\Pages;

use App\Filament\Resources\StoreReturnResource;
use App\Models\StoreReturn;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStoreReturns extends ListRecords
{
    use HasExportAction;

    protected static string $resource = StoreReturnResource::class;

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
            'columns' => ['id', 'return_number', 'returnedBy.display_name', 'status', 'description', 'created_at'],
            'headers' => ['ID', 'RETURN #', 'RETURNED BY', 'STATUS', 'DESCRIPTION', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.store-returns-pdf';
    }

    public function getExportData()
    {
        return StoreReturn::with('returnedBy')->latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'store-returns-list';
    }

    public function getExportTitle(): string
    {
        return 'Store Returns Information';
    }
}
