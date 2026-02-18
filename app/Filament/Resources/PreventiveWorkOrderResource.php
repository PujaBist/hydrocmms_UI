<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PreventiveWorkOrderResource\Pages;
use App\Models\PreventiveWorkOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Navigation\NavigationItem;
use Illuminate\Database\Eloquent\Builder;

class PreventiveWorkOrderResource extends Resource
{
    protected static ?string $model = PreventiveWorkOrder::class;

    protected static ?string $navigationLabel = 'Preventive Work Orders';

    protected static ?string $navigationGroup = 'Work Orders';
    
    protected static ?int $navigationSort = 0;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    // Use the default Resource navigation items so the resource's parent
    // entry is registered and the page-level submenus can attach to it.
    public static function getNavigationItems(): array
    {
        return parent::getNavigationItems();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Your form fields here
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('WO ID')->sortable(),
                // Add your columns here
            ])
            ->filters([
                // Filters are handled by the custom Page queries, 
                // but you can add general filters here.
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPreventiveWorkOrders::route('/'),
            'open' => Pages\ListPreventiveWorkOrdersOpen::route('/open'),
            'assigned' => Pages\ListPreventiveWorkOrdersAssigned::route('/assigned'),
            'closed' => Pages\ListPreventiveWorkOrdersClosed::route('/closed'),
            'verified' => Pages\ListPreventiveWorkOrdersVerified::route('/verified'),
            'create' => Pages\CreatePreventiveWorkOrder::route('/create'),
            'edit' => Pages\EditPreventiveWorkOrder::route('/{record}/edit'),
        ];
    }
}