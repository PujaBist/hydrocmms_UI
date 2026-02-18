<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GlobalConfigurationResource\Pages;
use App\Filament\Resources\GlobalConfigurationResource\RelationManagers;
use App\Models\GlobalConfiguration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class GlobalConfigurationResource extends Resource
{
    protected static ?string $model = GlobalConfiguration::class;

    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'Global Configurations';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?int    $navigationSort  = 23;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('value')
                    ->label('Value')
                    ->numeric()
                    ->visible(fn($record) => $record && in_array($record->key, ['digit_padding', 'wo_deadline_days']))
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label('Key')->sortable(),
                TextColumn::make('value')
                    ->label('Value')
                    ->formatStateUsing(function ($state, $record) {
                        if (in_array($record->key, ['auto_shift_generation', 'forced_maintenance'])) {
                            return $state ? 'Enabled' : 'Disabled';
                        }
                        return is_array($state) ? json_encode($state) : (string) $state;
                    })
                    ->badge()
                    ->color(fn ($state, $record) => 
                        in_array($record->key, ['auto_shift_generation', 'forced_maintenance']) 
                            ? ($state ? 'success' : 'danger') 
                            : 'gray'
                    ),
                TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('toggle')
                    ->label(fn ($record) => $record->value ? 'Disable' : 'Enable')
                    ->icon(fn ($record) => $record->value ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn ($record) => $record->value ? 'danger' : 'success')
                    ->visible(fn ($record) => in_array($record->key, ['auto_shift_generation', 'forced_maintenance']))
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['value' => !$record->value]);
                    }),
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => in_array($record->key, ['digit_padding', 'wo_deadline_days'])),
            ])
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
            'index' => Pages\ListGlobalConfigurations::route('/'),
          
        ];
    }
}
