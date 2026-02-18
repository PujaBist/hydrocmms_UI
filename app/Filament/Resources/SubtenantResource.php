<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubtenantResource\Pages;
use App\Filament\Resources\SubtenantResource\RelationManagers;
use App\Models\Client;
use App\Models\Subtenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubtenantResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?string $navigationGroup = 'Subscription Management';
    protected static ?int    $navigationSort  = 42;
    protected static ?string $navigationLabel = 'Clients';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('admin_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('admin_email')
                    ->searchable(),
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
            'index' => Pages\ListSubtenants::route('/'),
            'create' => Pages\CreateSubtenant::route('/create'),
            'edit' => Pages\EditSubtenant::route('/{record}/edit'),
        ];
    }
}
