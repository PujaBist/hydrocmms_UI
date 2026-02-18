<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CorrectiveWorkOrderResource\Pages;
use App\Filament\Resources\CorrectiveWorkOrderResource\RelationManagers;
use App\Models\CorrectiveWorkOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Tabs;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class CorrectiveWorkOrderResource extends Resource
{
    protected static ?string $model = CorrectiveWorkOrder::class;

    protected static ?string $navigationLabel = 'Corrective Work Orders';

    protected static ?string $navigationGroup = 'Work Orders';
    protected static ?int    $navigationSort  = 1;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('CorrectiveTabs')
                    ->tabs([
                        Tabs\Tab::make('General')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->columnSpan('full'),

                                Grid::make(2)
                                    ->schema([
                                        Select::make('observed_by_id')
                                            ->label('Observed By')
                                            ->relationship('observedBy', 'display_name')
                                            ->searchable()
                                            ->required(),

                                        DateTimePicker::make('fault_date')
                                            ->label('Fault Date')
                                            ->default(now())
                                            ->required(),

                                        Select::make('priority')
                                            ->label('Priority')
                                            ->options([
                                                'immediate' => 'Immediate',
                                                'high' => 'High',
                                                'normal' => 'Normal',
                                            ])
                                            ->default('immediate')
                                            ->required(),

                                        Select::make('assigned_to_id')
                                            ->label('Assign To Technician')
                                            ->relationship('assignedTo', 'display_name')
                                            ->searchable()
                                            ->nullable(),

                                        Select::make('location_id')
                                            ->label('Location')
                                            ->options(fn () => \App\Models\Location::whereNull('parent_id')->pluck('location_name', 'id'))
                                            ->reactive()
                                            ->afterStateUpdated(fn ($state, $set) => $set('sub_location_id', null)),

                                        Select::make('sub_location_id')
                                            ->label('Sublocation')
                                            ->options(fn (callable $get) => \App\Models\Location::where('parent_id', $get('location_id'))->pluck('location_name', 'id'))
                                            ->searchable()
                                            ->nullable(),

                                        Select::make('asset_id')
                                            ->label('Asset')
                                            ->relationship('asset', 'asset_name')
                                            ->searchable()
                                            ->nullable(),
                                    ])
                                    ->columns(2),

                                Grid::make(3)
                                    ->schema([
                                        RichEditor::make('description')
                                            ->label('Fault Description')
                                            ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link'])
                                            ->columnSpan(1),

                                        RichEditor::make('instruction')
                                            ->label('Instructions')
                                            ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link'])
                                            ->columnSpan(1),

                                        RichEditor::make('safety_measures')
                                            ->label('Safety Measures')
                                            ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link'])
                                            ->columnSpan(1),
                                    ])
                                    ->columns(3),
                            ])
                            ->icon('heroicon-o-document-text'),

                        Tabs\Tab::make('Resources')
                            ->schema([
                                \Filament\Forms\Components\Grid::make(3)
                                    ->schema([
                                        \Filament\Forms\Components\Repeater::make('resources.consumables')
                                            ->label('Consumables')
                                            ->schema([
                                                \Filament\Forms\Components\Select::make('consumable_id')
                                                    ->label('Consumable')
                                                    ->options(fn () => \App\Models\Consumable::orderBy('name')->pluck('name', 'id'))
                                                    ->searchable()
                                                    ->required(),

                                                \Filament\Forms\Components\TextInput::make('qty')
                                                    ->label('Qty')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required(),
                                            ])
                                            ->createItemButtonLabel('+ Add')
                                            ->columns(1)
                                            ->columnSpan(1),

                                        \Filament\Forms\Components\Repeater::make('resources.spares')
                                            ->label('Spares')
                                            ->schema([
                                                \Filament\Forms\Components\Select::make('item_id')
                                                    ->label('Spare')
                                                    ->options(fn () => \App\Models\ExtraItem::orderBy('name')->pluck('name', 'id'))
                                                    ->searchable()
                                                    ->required(),

                                                \Filament\Forms\Components\TextInput::make('qty')
                                                    ->label('Qty')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required(),
                                            ])
                                            ->createItemButtonLabel('+ Add')
                                            ->columns(1)
                                            ->columnSpan(1),

                                        \Filament\Forms\Components\Repeater::make('resources.tools')
                                            ->label('Tools / Equipment')
                                            ->schema([
                                                \Filament\Forms\Components\Select::make('item_id')
                                                    ->label('Tool / Equipment')
                                                    ->options(fn () => \App\Models\Tackle::orderBy('name')->pluck('name', 'id'))
                                                    ->searchable()
                                                    ->required(),

                                                \Filament\Forms\Components\TextInput::make('qty')
                                                    ->label('Qty')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required(),
                                            ])
                                            ->createItemButtonLabel('+ Add')
                                            ->columns(1)
                                            ->columnSpan(1),
                                    ])
                                    ->columns(3),
                            ])
                            ->icon('heroicon-o-wrench'),

                        Tabs\Tab::make('Forms')
                            ->schema([
                                \Filament\Forms\Components\CheckboxList::make('forms')
                                    ->label('Select forms to associate')
                                    ->options(fn () => \App\Models\Form::orderBy('name')->pluck('name', 'id'))
                                    ->columns(1),
                            ])
                            ->icon('heroicon-o-document'),

                        Tabs\Tab::make('Media')
                            ->schema([
                                \Filament\Forms\Components\FileUpload::make('media')
                                    ->label('Upload Media Files')
                                    ->multiple()
                                    ->directory('corrective-work-orders')
                                    ->preserveFilenames()
                                    ->enableReordering()
                                    ->imagePreviewHeight('120')
                                    ->columnSpan('full'),
                            ])
                            ->icon('heroicon-o-photo'),
                    ])
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('WO ID')->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('priority')
                    ->label('Priority')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('location.location_name')
                    ->label('Location')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('asset.asset_name')
                    ->label('Asset')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCorrectiveWorkOrders::route('/'),
            'create' => Pages\CreateCorrectiveWorkOrder::route('/create'),
            'view' => Pages\ViewCorrectiveWorkOrder::route('/{record}/view'),
            // 'edit' => Pages\EditCorrectiveWorkOrder::route('/{record}/edit'),
        ];
    }
}
