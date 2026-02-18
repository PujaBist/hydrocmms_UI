<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReceiptResource\Pages;
use App\Filament\Resources\ReceiptResource\RelationManagers;
use App\Models\Receipt;
use App\Models\Consumable;
use App\Models\ExtraItem;
use App\Models\Tackle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReceiptResource extends Resource
{
    protected static ?string $model = Receipt::class;
    protected static ?string $navigationGroup = 'Movements';
    protected static ?string $navigationLabel = 'Receipts';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?int    $navigationSort  = 25;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('entry_by')->default(fn () => auth()->id()),

                Grid::make(2)
                    ->schema([
                        TextInput::make('receipt_number')
                            ->label('Receipt Number')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('description')
                            ->label('Description')
                            ->nullable()
                            ->columnSpan(1),

                        DatePicker::make('bill_date')
                            ->label('Bill Date')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('bill_amount')
                            ->label('Bill Amount')
                            ->numeric()
                            ->default(0.00)
                            ->required()
                            ->columnSpan(1),

                        Select::make('payment_method')
                            ->label('Payment Method')
                            ->options([
                                'cash' => 'Cash',
                                'cheque' => 'Cheque',
                                'credit' => 'Credit',
                            ])
                            ->default('cash')
                            ->columnSpan(1),

                        TextInput::make('bank_name')
                            ->label('Bank Name')
                            ->nullable()
                            ->visible(fn ($get) => $get('payment_method') === 'cheque')
                            ->columnSpan(1),

                        TextInput::make('cheque_number')
                            ->label('Cheque Number')
                            ->nullable()
                            ->visible(fn ($get) => $get('payment_method') === 'cheque')
                            ->columnSpan(1),

                    ])
                    ->columns(2),

                Repeater::make('items')
                    ->relationship('receiptables')
                    ->label('Items')
                    ->schema([
                        Select::make('receiptable_type')
                            ->label('Category')
                            ->options([
                                Consumable::class => 'Consumable',
                                ExtraItem::class => 'Spare Part',
                                Tackle::class => 'Tool / Equipment',
                            ])
                            ->reactive()
                            ->required()
                            ->columnSpan(1),

                        Select::make('receiptable_id')
                            ->label('Item')
                            ->options(fn (callable $get) => match ($get('receiptable_type')) {
                                Consumable::class => Consumable::orderBy('name')->pluck('name', 'id'),
                                ExtraItem::class => ExtraItem::orderBy('name')->pluck('name', 'id'),
                                Tackle::class => Tackle::orderBy('name')->pluck('name', 'id'),
                                default => [],
                            })
                            ->searchable()
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('qty')
                            ->label('Quantity')
                            ->numeric()
                            ->default(1)
                            ->columnSpan(1),

                        TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->default(0.00)
                            ->columnSpan(1),
                    ])
                    ->createItemButtonLabel('+ Add Item')
                    ->columns(4)
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('receipt_number')->label('Ref')->sortable(),
                Tables\Columns\TextColumn::make('bill_date')->label('Bill Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('bill_amount')->label('Amount')->formatStateUsing(fn($state) => number_format($state, 2))->sortable(),
                Tables\Columns\TextColumn::make('payment_method')->label('Payment')->sortable(),
                Tables\Columns\TextColumn::make('entryBy.name')->label('Entered By')->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => [
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'paid' => 'Paid',
                        'rejected' => 'Rejected',
                    ][$state] ?? $state)
                    ->colors([
                        'pending' => 'warning',
                        'approved' => 'success',
                        'paid' => 'success',
                        'rejected' => 'danger',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'paid' => 'Paid',
                    'rejected' => 'Rejected',
                ]),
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
            'index' => Pages\ListReceipts::route('/'),
            'create' => Pages\CreateReceipt::route('/create'),
            'edit' => Pages\EditReceipt::route('/{record}/edit'),
        ];
    }
}
