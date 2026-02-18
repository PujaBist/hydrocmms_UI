<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TackleResource\Pages;
use App\Filament\Resources\TackleResource\RelationManagers;
use App\Models\Tackle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TackleResource extends Resource
{
    protected static ?string $model = Tackle::class;

    protected static ?string $navigationGroup = 'Inventory';
    protected static ?string $navigationLabel = 'Tackles';
    protected static ?string $navigationIcon = 'heroicon-o-wrench';
    protected static ?int    $navigationSort  = 13;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->maxLength(500)
                    ->nullable(),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('inventory_code')
                            ->label('Inventory Code')
                            ->maxLength(150)
                            ->nullable(),

                        Forms\Components\Select::make('tackle_type')
                            ->label('Tackle Type')
                            ->options([
                                'tools' => 'Tools',
                                'equipments' => 'Equipments',
                            ])
                            ->default('tools')
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function (callable $set) {
                                $set('inventory_type_id', null);
                            }),
                    ]),

                Forms\Components\Grid::make(3)
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->placeholder('0.00')
                            ->dehydrated(false)
                            ->nullable(),

                        Forms\Components\TextInput::make('min_stock')
                            ->label('Min Stock')
                            ->numeric()
                            ->nullable(),

                        Forms\Components\TextInput::make('stock_defective')
                            ->label('Stock Defective')
                            ->numeric()
                            ->nullable(),
                    ]),

                Forms\Components\FileUpload::make('image_url')
                    ->label('Product Image')
                    ->image()
                    ->directory('tackles')
                    ->preserveFilenames()
                    ->nullable(),

                Forms\Components\Select::make('inventory_type_id')
                    ->label('Inventory Type')
                    ->options(fn (callable $get) => \App\Models\InventoryType::where('type', $get('tackle_type') ?? 'tools')->pluck('type_name', 'id'))
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('type_name')
                            ->label('Type Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->createOptionUsing(function (array $data, callable $get) {
                        return \App\Models\InventoryType::create(array_merge($data, ['type' => $get('tackle_type') ?? 'tools']))->getKey();
                    })
                    ->editOptionForm([
                        Forms\Components\TextInput::make('type_name')
                            ->label('Type Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->nullable(),

                Forms\Components\Select::make('location_parent')
                    ->label('Location')
                    ->options(fn () => \App\Models\Location::whereNull('parent_id')->pluck('location_name', 'id'))
                    ->reactive()
                    ->dehydrated(false)
                    ->afterStateUpdated(function (callable $set, $state) {
                        if ($state === null) {
                            $set('location_id', null);

                            return;
                        }

                        $hasChildren = \App\Models\Location::where('parent_id', $state)->exists();

                        if (! $hasChildren) {
                            $set('location_id', $state);
                        } else {
                            $set('location_id', null);
                        }
                    }),

                Forms\Components\Select::make('location_id')
                    ->label('Sublocation')
                    ->options(fn (callable $get) => \App\Models\Location::where('parent_id', $get('location_parent'))->pluck('location_name', 'id'))
                    ->reactive()
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\TextInput::make('stock')
                    ->label('Stock')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('inventory_code')
                    ->label('Inventory Code')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tackle_type')
                    ->label('Type')
                    ->formatStateUsing(fn ($state) => $state ? ucwords(str_replace('_', ' ', $state)) : null)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('inventoryType.type_name')
                    ->label('Type')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('location.location_name')
                    ->label('Location')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Stock')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('inventory_type_id')
                    ->label('Inventory Type')
                    ->relationship('inventoryType', 'type_name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTackles::route('/'),
            'create' => Pages\CreateTackle::route('/create'),
            'edit' => Pages\EditTackle::route('/{record}/edit'),
        ];
    }
}
