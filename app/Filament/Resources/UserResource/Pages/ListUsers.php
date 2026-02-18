<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Services\PdfExportService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\Response;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('downloadPdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn() => $this->downloadUsersPdf()),
        ];
    }

    public function downloadUsersPdf(): Response
    {
        $users = User::with(['department', 'roles'])->get();

        $service = app(PdfExportService::class);

        return $service->exportFromView(
            'exports.users-pdf',
            ['users' => $users],
            'users-list',
            'landscape'
        );
    }
}

