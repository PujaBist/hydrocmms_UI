<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExtraItemResource\Pages;
use App\Filament\Resources\ExtraItemResource\RelationManagers;
use App\Models\ExtraItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExtraItemResource extends Resource
{
    protected static ?string $model = ExtraItem::class;

    protected static ?string $navigationGroup = 'Inventory';
    protected static ?string $navigationLabel = 'Extra Items';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?int    $navigationSort  = 12;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // top row: match Consumable layout (name + short field aligned)
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                // place description in the second column visually (matches Consumable's 'maker' position)
                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->maxLength(500)
                    ->nullable(),

                // Inventory code row (left column)
                Forms\Components\TextInput::make('inventory_code')
                    ->label('Inventory Code')
                    ->maxLength(150)
                    ->nullable(),

                Forms\Components\Grid::make(3)
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->placeholder('0.00')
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
                    ->directory('extra_items')
                    ->preserveFilenames()
                    ->nullable(),

                Forms\Components\Select::make('inventory_type_id')
                    ->label('Inventory Type')
                    ->options(fn () => \App\Models\InventoryType::where('type', 'extra_items')->pluck('type_name', 'id'))
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('type_name')
                            ->label('Type Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->createOptionUsing(function (array $data) {
                        return \App\Models\InventoryType::create(array_merge($data, ['type' => 'extra_items']))->getKey();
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
                    ->label('Total Stock')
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

                Tables\Columns\TextColumn::make('inventoryType.type_name')
                    ->label('Type')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('location.location_name')
                    ->label('Location')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Stock')
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->money('usd', true)
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListExtraItems::route('/'),
            'create' => Pages\CreateExtraItem::route('/create'),
            'edit' => Pages\EditExtraItem::route('/{record}/edit'),
        ];
    }
}
