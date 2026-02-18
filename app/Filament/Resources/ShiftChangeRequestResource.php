<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShiftChangeRequestResource\Pages;
use App\Filament\Resources\ShiftChangeRequestResource\RelationManagers;
use App\Models\ShiftChangeRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShiftChangeRequestResource extends Resource
{
    protected static ?string $model = ShiftChangeRequest::class;

    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationGroup = 'Roster Management';
    protected static ?string $navigationLabel = 'Shift Change Requests';
    protected static ?int $navigationSort = 37;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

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
            ->actions([])
            ->bulkActions([]);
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
            'index' => Pages\ListShiftChangeRequests::route('/'),
        ];
    }
}
