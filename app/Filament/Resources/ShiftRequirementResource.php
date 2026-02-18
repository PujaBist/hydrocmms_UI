<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShiftRequirementResource\Pages;
use App\Filament\Resources\ShiftRequirementResource\RelationManagers;
use App\Models\ShiftRequirement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShiftRequirementResource extends Resource
{
    protected static ?string $model = ShiftRequirement::class;

    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationGroup = 'Roster Management';
    protected static ?string $navigationLabel = 'Calendar View';
    protected static ?int $navigationSort = 38;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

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
            'index' => Pages\ListShiftRequirements::route('/'),
        ];
    }
}
