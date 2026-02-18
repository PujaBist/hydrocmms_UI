<?php

namespace App\Traits;

use App\Services\PdfExportService;
use Filament\Actions;
use Symfony\Component\HttpFoundation\Response;

trait HasExportAction
{
    /**
     * Get the configured column headers for export
     * Child class must override this method
     * 
     * Must return an array with:
     * [
     *     'columns' => [...],
     *     'headers' => [...],
     * ]
     */
    public function getExportConfig(): array
    {
        return [
            'columns' => [],
            'headers' => [],
        ];
    }

    /**
     * Get the view name for export (e.g., 'exports.roles-pdf')
     * Child class must override this method
     */
    public function getExportViewName(): string
    {
        return 'exports.generic-pdf';
    }

    /**
     * Get the model data to export
     * Child class must override this method
     */
    public function getExportData()
    {
        return [];
    }

    /**
     * Get the filename for the exported PDF
     * Child class must override this method  
     */
    public function getExportFilename(): string
    {
        return 'export';
    }

    /**
     * Get the page title for the PDF
     */
    public function getExportTitle(): string
    {
        return 'Export Report';
    }

    /**
     * Add the download action to header
     */
    protected function getHeaderActions(): array
    {
        $actions = parent::getHeaderActions();

        return [
            Actions\Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn() => $this->downloadPdf()),
            ...$actions,
        ];
    }

    /**
     * Generate and download the PDF
     */
    public function downloadPdf(): Response
    {
        $config = $this->getExportConfig();
        $data = $this->getExportData();
        $viewName = $this->getExportViewName();
        $title = $this->getExportTitle();
        $filename = $this->getExportFilename();

        $service = app(PdfExportService::class);

        return $service->exportFromView(
            $viewName,
            [
                'data' => $data,
                'columns' => $config['columns'] ?? [],
                'headers' => $config['headers'] ?? [],
                'title' => $title,
            ],
            $filename,
            'landscape'
        );
    }
}
