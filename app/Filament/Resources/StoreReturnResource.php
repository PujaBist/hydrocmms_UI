<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreReturnResource\Pages;
use App\Filament\Resources\StoreReturnResource\RelationManagers;
use App\Models\StoreReturn;
use App\Models\Consumable;
use App\Models\ExtraItem;
use App\Models\Tackle;
use App\Models\InventoryType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Support\Enums\Alignment;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StoreReturnResource extends Resource
{
    protected static ?string $model = StoreReturn::class;
    protected static ?string $navigationGroup = 'Movements';
    protected static ?string $navigationLabel = 'Store Returns';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?int    $navigationSort  = 27;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('returned_by_id')->default(fn () => auth()->id()),

                Grid::make(2)
                    ->schema([
                        TextInput::make('return_number')
                            ->label('Ref Code (Optional)')
                            ->nullable()
                            ->columnSpan(1),

                        Select::make('requisition_id')
                            ->label('Requisition Ref (Optional)')
                            ->options(fn () => \App\Models\Requisition::orderBy('requisition_number')->pluck('requisition_number', 'id'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Select to validate return qty against request.')
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Select::make('inventory_type_id')
                    ->label('General Type')
                    ->options(fn () => InventoryType::orderBy('type_name')->pluck('type_name', 'id'))
                    ->searchable()
                    ->columnSpan(2),

                Repeater::make('items')
                    ->relationship('storeReturnables')
                    ->label('Items to Return')
                    ->schema([
                        Select::make('returnable_type')
                            ->label('Category')
                            ->options([
                                Consumable::class => 'Consumable',
                                ExtraItem::class => 'Spare Part',
                                Tackle::class => 'Tool / Equipment',
                            ])
                            ->reactive()
                            ->required()
                            ->columnSpan(1),

                        Select::make('returnable_id')
                            ->label('Item')
                            ->options(fn (callable $get) => match ($get('returnable_type')) {
                                Consumable::class => Consumable::orderBy('name')->pluck('name', 'id'),
                                ExtraItem::class => ExtraItem::orderBy('name')->pluck('name', 'id'),
                                Tackle::class => Tackle::orderBy('name')->pluck('name', 'id'),
                                default => [],
                            })
                            ->searchable()
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('qty')
                            ->label('Return Qty')
                            ->numeric()
                            ->default(1)
                            ->columnSpan(1),

                        TextInput::make('notes')
                            ->label('Notes')
                            ->nullable()
                            ->columnSpan(1),
                    ])
                    ->addActionAlignment(Alignment::End)
                    ->createItemButtonLabel('+ Add Item')
                    ->columns(4)
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('return_number')->label('Ref')->sortable(),
                Tables\Columns\TextColumn::make('requisition.requisition_number')->label('Requisition')->sortable(),
                Tables\Columns\TextColumn::make('returnedBy.name')->label('Returned By')->sortable(),
                Tables\Columns\BadgeColumn::make('status')->label('Status')
                    ->formatStateUsing(fn ($state) => [
                        'pending' => 'Pending',
                        'processed' => 'Processed',
                        'rejected' => 'Rejected',
                    ][$state] ?? $state)
                    ->colors(['pending' => 'warning','processed' => 'success','rejected' => 'danger'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'processed' => 'Processed',
                    'rejected' => 'Rejected',
                ])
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
            'index' => Pages\ListStoreReturns::route('/'),
            'create' => Pages\CreateStoreReturn::route('/create'),
            'edit' => Pages\EditStoreReturn::route('/{record}/edit'),
        ];
    }
}
