<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequisitionableResource\Pages;
use App\Filament\Resources\RequisitionableResource\RelationManagers;
use App\Models\Requisitionable;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RequisitionableResource extends Resource
{
    protected static ?string $model = Requisitionable::class;
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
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
            'index' => Pages\ListRequisitionables::route('/'),
            'create' => Pages\CreateRequisitionable::route('/create'),
            'edit' => Pages\EditRequisitionable::route('/{record}/edit'),
        ];
    }
}
