<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use App\Models\Role;
use App\Traits\HasExportAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRoles extends ListRecords
{
    use HasExportAction;

    protected static string $resource = RoleResource::class;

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
            'columns' => ['id', 'name', 'permissions_count', 'created_at'],
            'headers' => ['ID', 'ROLE', 'PERMISSIONS', 'CREATED'],
        ];
    }

    public function getExportViewName(): string
    {
        return 'exports.roles-pdf';
    }

    public function getExportData()
    {
        return Role::withCount('permissions')->get();
    }

    public function getExportFilename(): string
    {
        return 'roles-list';
    }

    public function getExportTitle(): string
    {
        return 'Roles Information';
    }
}
