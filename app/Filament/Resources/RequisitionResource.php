<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequisitionResource\Pages;
use App\Filament\Resources\RequisitionResource\RelationManagers;
use App\Models\Requisition;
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

class RequisitionResource extends Resource
{
    protected static ?string $model = Requisition::class;
    protected static ?string $navigationGroup = 'Movements';
    protected static ?string $navigationLabel = 'Requisitions';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int    $navigationSort  = 26;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('requested_by_id')->default(fn () => auth()->id()),

                Grid::make(2)
                    ->schema([
                        TextInput::make('requisition_number')
                            ->label('Ref Code')
                            ->required()
                            ->columnSpan(1),

                        Select::make('inventory_type_id')
                            ->label('Category')
                            ->options(fn () => InventoryType::orderBy('type_name')->pluck('type_name', 'id'))
                            ->searchable()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Repeater::make('items')
                    ->relationship('requisitionables')
                    ->label('Items')
                    ->schema([
                        Select::make('requisitionable_type')
                            ->label('Category')
                            ->options([
                                Consumable::class => 'Consumable',
                                ExtraItem::class => 'Spare Part',
                                Tackle::class => 'Tool / Equipment',
                            ])
                            ->reactive()
                            ->required()
                            ->columnSpan(1),

                        Select::make('requisitionable_id')
                            ->label('Item')
                            ->options(fn (callable $get) => match ($get('requisitionable_type')) {
                                Consumable::class => Consumable::orderBy('name')->pluck('name', 'id'),
                                ExtraItem::class => ExtraItem::orderBy('name')->pluck('name', 'id'),
                                Tackle::class => Tackle::orderBy('name')->pluck('name', 'id'),
                                default => [],
                            })
                            ->searchable()
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('qty')
                            ->label('Request Qty')
                            ->numeric()
                            ->default(1)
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
                Tables\Columns\TextColumn::make('requisition_number')->label('Ref')->sortable(),
                Tables\Columns\TextColumn::make('inventoryType.type_name')->label('Category')->sortable(),
                Tables\Columns\TextColumn::make('requestedBy.name')->label('Requested By')->sortable(),
                Tables\Columns\BadgeColumn::make('status')->label('Status')
                    ->formatStateUsing(fn ($state) => [
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'fulfilled' => 'Fulfilled',
                        'rejected' => 'Rejected',
                    ][$state] ?? $state)
                    ->colors(['pending' => 'warning','approved' => 'success','fulfilled' => 'success','rejected' => 'danger'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'fulfilled' => 'Fulfilled',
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
            'index' => Pages\ListRequisitions::route('/'),
            'create' => Pages\CreateRequisition::route('/create'),
            'edit' => Pages\EditRequisition::route('/{record}/edit'),
        ];
    }
}
