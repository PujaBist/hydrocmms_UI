<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenantResource\Pages;
use App\Filament\Resources\TenantResource\RelationManagers;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;
    protected static ?string $navigationGroup = 'Subscription Management';
    protected static ?int    $navigationSort  = 41;
    protected static ?string $navigationLabel = 'HEP';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('client_id')->label('Client')
                    ->relationship('client', 'name')
                    ->required(),
                Forms\Components\TextInput::make('name')->label('Hydropower Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('admin_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('hardware_id')->label('Server Hardware ID')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('os')->label('Server OS')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('mac_address')->label('Server MAC Address')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('cpu_id')->label('Server CPU ID')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('motherboard_serial')->label('Server Motherboard Serial Number')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('subscription_start')
                    ->required(),
                Forms\Components\DatePicker::make('subscription_ends')
                    ->required(),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('database')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('admin_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('hardware_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('os')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mac_address')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cpu_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('motherboard_serial')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subscription_start')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subscription_ends')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('database')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit' => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}
