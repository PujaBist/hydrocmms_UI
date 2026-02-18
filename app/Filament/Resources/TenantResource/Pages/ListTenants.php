<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use App\Models\Tenant;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenants extends ListRecords
{
    use HasExportAction;

    protected static string $resource = TenantResource::class;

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
            'columns' => ['id', 'name', 'admin_email', 'slug', 'subscription_start', 'subscription_ends', 'created_at'],
            'headers' => ['ID', 'NAME', 'EMAIL', 'SLUG', 'SUBSCRIPTION START', 'SUBSCRIPTION ENDS', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.tenants-pdf';
    }

    public function getExportData()
    {
        return Tenant::latest()->get();
    }

    public function getExportFilename(): string
    {
        return 'tenants-list';
    }

    public function getExportTitle(): string
    {
        return 'Tenants Information';
    }
}
