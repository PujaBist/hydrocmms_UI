<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkOrderTemplateResource\Pages;
use App\Filament\Resources\WorkOrderTemplateResource\RelationManagers;
use App\Models\WorkOrderTemplate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Location;
use App\Models\Asset;
use App\Models\Form as SysForm;
use App\Models\Consumable;
use App\Models\ExtraItem;
use App\Models\Tackle;

class WorkOrderTemplateResource extends Resource
{
    protected static ?string $model = WorkOrderTemplate::class;

    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'Work Order Templates';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int    $navigationSort  = 25;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->columnSpan(2),

                        Select::make('priority')
                            ->options([
                                'p1-Urgent' => 'p1 - Urgent',
                                'p2-Normal' => 'p2 - Normal',
                            ])
                            ->default('p2-Normal'),

                        Select::make('location_parent')
                            ->label('Location (parent)')
                            ->options(fn () => Location::whereNull('parent_id')->pluck('location_name', 'id'))
                            ->reactive()
                            ->dehydrated(false)
                            ->formatStateUsing(fn ($state, $record) => $record?->location?->parent_id)
                            ->required()
                            ->afterStateUpdated(fn ($state, $set) => $set('location_id', null)),

                        Select::make('location_id')
                            ->label('Sublocation')
                            ->options(fn (callable $get) => Location::where('parent_id', $get('location_parent'))->pluck('location_name', 'id'))
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, $set) => $set('asset_id', null))
                            ->required(),

                        Select::make('asset_id')
                            ->label('Asset')
                            ->options(fn (callable $get) => $get('location_id') 
                                ? Asset::where('location_id', $get('location_id'))->pluck('asset_name', 'id')
                                : []
                            )
                            ->searchable()
                            ->reactive()
                            ->required(),

                        Select::make('schedule_type')
                            ->options([
                                'day' => 'Day',
                                'week' => 'Week',
                                'month' => 'Month',
                                'year' => 'Year',
                            ])
                            ->default('day'),

                        TextInput::make('schedule_interval')
                            ->label('Interval')
                            ->numeric()
                            ->default(1),

                        DatePicker::make('schedule_start')
                            ->label('Schedule start'),

                        Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'paused' => 'Paused',
                                'closed' => 'Closed',
                            ])
                            ->default('active'),

                        Toggle::make('pause_generation')
                            ->label('Pause generation')
                            ->columnSpan(1),
                    ])
                    ->columns(3),

                RichEditor::make('description')
                    ->columnSpan('full')
                    ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link']),

                Grid::make(2)
                    ->schema([
                        RichEditor::make('instructions')
                            ->label('Instructions'),

                        RichEditor::make('safety_measures')
                            ->label('Safety measures'),
                    ])
                    ->columns(2),

                /*
                 * Required Forms (single, full-width repeater filtered by item_type = Form)
                 */
                Repeater::make('required_forms')
                    ->relationship('templateItems', fn ($query) => $query->where('item_type', SysForm::class))
                    ->label('Required Forms')
                    ->schema([
                        Hidden::make('item_type')->default(SysForm::class),

                        Select::make('item_id')
                            ->label('Add Form to Template')
                            ->options(fn () => SysForm::orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                    ])
                    ->createItemButtonLabel('+ Add Form to Template')
                    ->columns(1)
                    ->columnSpan('full'),

                /*
                 * Inventory & Equipment (three side-by-side repeaters)
                 */
                Grid::make(3)
                    ->schema([
                        Repeater::make('consumables')
                            ->relationship('templateItems', fn ($query) => $query->where('item_type', Consumable::class))
                            ->label('CONSUMABLES')
                            ->schema([
                                Hidden::make('item_type')->default(Consumable::class),

                                Select::make('item_id')
                                    ->label('+ Add Consumable')
                                    ->options(fn () => Consumable::orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->nullable(),

                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->nullable(),
                            ])
                            ->createItemButtonLabel('+ Add Consumable')
                            ->columns(1)
                            ->columnSpan(1),

                        Repeater::make('spares')
                            ->relationship('templateItems', fn ($query) => $query->where('item_type', ExtraItem::class))
                            ->label('SPARES')
                            ->schema([
                                Hidden::make('item_type')->default(ExtraItem::class),

                                Select::make('item_id')
                                    ->label('+ Add Spare Part')
                                    ->options(fn () => ExtraItem::orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->nullable(),

                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->nullable(),
                            ])
                            ->createItemButtonLabel('+ Add Spare Part')
                            ->columns(1)
                            ->columnSpan(1),

                        Repeater::make('tools')
                            ->relationship('templateItems', fn ($query) => $query->where('item_type', Tackle::class))
                            ->label('TOOLS / EQUIPMENT')
                            ->schema([
                                Hidden::make('item_type')->default(Tackle::class),

                                Select::make('item_id')
                                    ->label('+ Add Tool/Equipment')
                                    ->options(fn () => Tackle::orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->nullable(),

                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->nullable(),
                            ])
                            ->createItemButtonLabel('+ Add Tool/Equipment')
                            ->columns(1)
                            ->columnSpan(1),
                    ])
                    ->columns(3),

                // Dispatchables removed — not required in this tenant's UI per request

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('location.location_name')->label('Location')->sortable(),
                TextColumn::make('asset.asset_name')->label('Asset')->sortable(),
                TextColumn::make('schedule_type')->label('Schedule')->sortable(),
                TextColumn::make('schedule_interval')->label('Interval')->sortable(),
                TextColumn::make('priority')->sortable(),
                TextColumn::make('status')->sortable(),
            ])
            ->filters([
                // add filters later if needed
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
            'index' => Pages\ListWorkOrderTemplates::route('/'),
            'create' => Pages\CreateWorkOrderTemplate::route('/create'),
            'edit' => Pages\EditWorkOrderTemplate::route('/{record}/edit'),
        ];
    }
}
