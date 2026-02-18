<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConsumableResource\Pages;
use App\Filament\Resources\ConsumableResource\RelationManagers;
use App\Models\Consumable;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ConsumableResource extends Resource
{
    protected static ?string $model = Consumable::class;

    protected static ?string $navigationGroup = 'Inventory';
    protected static ?string $navigationLabel = 'Consumables';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?int    $navigationSort  = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('maker')
                    ->label('Maker')
                    ->maxLength(255),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('description')
                            ->label('Description')
                            ->maxLength(500)
                            ->nullable(),

                        Forms\Components\TextInput::make('msn_code')
                            ->label('MSN Code')
                            ->maxLength(100),
                    ]),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('inventory_code')
                            ->label('Inventory Code')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('model_no')
                            ->label('Model No')
                            ->maxLength(100),
                    ]),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('drawing_code')
                            ->label('Drawing Code')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('unit')
                            ->label('Unit')
                            ->maxLength(50),
                    ]),

                Forms\Components\RichEditor::make('technical_specifications')
                    ->label('Technical Specifications')
                    ->nullable(),

                Forms\Components\Grid::make(3)
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->placeholder('0.00'),

                        Forms\Components\TextInput::make('min_stock')
                            ->label('Min Stock')
                            ->numeric(),

                        Forms\Components\TextInput::make('stock_defective')
                            ->label('Stock Defective')
                            ->numeric(),
                    ]),

                Forms\Components\FileUpload::make('image_url')
                    ->label('Product Image')
                    ->image()
                    ->directory('consumables')
                    ->preserveFilenames()
                    ->nullable(),

                Forms\Components\Select::make('inventory_type_id')
                    ->label('Inventory Type')
                    ->options(fn () => \App\Models\InventoryType::where('type', 'consumables')->pluck('type_name', 'id'))
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('type_name')
                            ->label('Type Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->createOptionUsing(function (array $data) {
                        return \App\Models\InventoryType::create(array_merge($data, ['type' => 'consumables']))->getKey();
                    })
                    ->editOptionForm([
                        Forms\Components\TextInput::make('type_name')
                            ->label('Type Name')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->nullable(),

                // Location + Sublocation (UI: choose parent location, then sublocation)
                Forms\Components\Select::make('location_parent')
                    ->label('Location')
                    ->options(fn () => \App\Models\Location::whereNull('parent_id')->pluck('location_name', 'id'))
                    ->reactive()
                    ->dehydrated(false)
                    ->afterStateUpdated(function (callable $set, $state) {
                        // if selected parent has no children, use it as the consumable's location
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

                Tables\Columns\TextColumn::make('maker')
                    ->label('Maker')
                    ->toggleable(),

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
            'index' => Pages\ListConsumables::route('/'),
            'create' => Pages\CreateConsumable::route('/create'),
            'edit' => Pages\EditConsumable::route('/{record}/edit'),
        ];
    }
}
