<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShiftTemplateResource\Pages;
use App\Filament\Resources\ShiftTemplateResource\RelationManagers;
use App\Models\ShiftTemplate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShiftTemplateResource extends Resource
{
    protected static ?string $model = ShiftTemplate::class;

    protected static ?string $navigationGroup = 'Roster Management';
    protected static ?string $navigationLabel = 'Shift Blueprints';
    protected static ?int $navigationSort = 35;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Blueprint Name')
                    ->placeholder('e.g. Morning Operational Shift')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('start_time')
                            ->label('Start Time')
                            ->placeholder('08:00')
                            ->required()
                            ->maxLength(5),

                        Forms\Components\TextInput::make('end_time')
                            ->label('End Time')
                            ->placeholder('16:00')
                            ->required()
                            ->maxLength(5),
                    ]),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Effective From')
                            ->required(),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Effective Until')
                            ->required(),
                    ]),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),

                // Personnel requirements shown as a relationship-backed repeater
                Forms\Components\Repeater::make('requirements')
                    ->label('Personnel Requirements')
                    ->relationship('requirements')
                    ->columns(3)
                    ->createItemButtonLabel('+ Add Requirement')
                    ->itemLabel(fn (?array $state): ?string => isset($state['role_id']) ? \App\Models\Role::where('id', $state['role_id'])->value('name') : null)
                    ->schema([
                        Forms\Components\Select::make('role_id')
                            ->label('Role')
                            ->relationship('role', 'name')
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('count')
                            ->label('Qty')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_time')
                    ->label('Start Time')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_time')
                    ->label('End Time')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Effective From')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Effective Until')
                    ->date()
                    ->sortable(),

                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),
            ])
            ->filters([
                // add filters later if required
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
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
            'index' => Pages\ListShiftTemplates::route('/'),
            'create' => Pages\CreateShiftTemplate::route('/create'),
            'edit' => Pages\EditShiftTemplate::route('/{record}/edit'),
        ];
    }
}
