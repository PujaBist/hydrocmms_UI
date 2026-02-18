<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PdfExportService
{
    /**
     * Generate a PDF export from HTML content
     */
    public function export(
        string $html,
        string $filename,
        string $orientation = 'portrait'
    ): Response {
        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', $orientation);

        return response()->streamDownload(
            fn() => print($pdf->output()),
            $filename . '-' . now()->format('Y-m-d-H-i-s') . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Generate PDF from a view and data
     */
    public function exportFromView(
        string $viewName,
        array $data,
        string $filename,
        string $orientation = 'portrait'
    ): Response {
        $html = view($viewName, $data)->render();
        return $this->export($html, $filename, $orientation);
    }
}
