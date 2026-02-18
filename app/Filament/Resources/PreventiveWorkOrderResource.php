<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PreventiveWorkOrderResource\Pages;
use App\Models\PreventiveWorkOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PreventiveWorkOrderResource extends Resource
{
    protected static ?string $model = PreventiveWorkOrder::class;

    protected static ?string $navigationLabel = 'Preventive Work Orders';

    protected static ?string $navigationGroup = 'Work Orders';
    
    protected static ?int $navigationSort = 0;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Select::make('template_id')
                        ->label('Work Order Template')
                        ->relationship('template', 'title')
                        ->searchable()
                        ->required(),

                    DateTimePicker::make('schedule_start_date')
                        ->label('Scheduled Start')
                        ->default(now())
                        ->required(),

                    Select::make('assigned_to')
                        ->label('Assign To')
                        ->relationship('assignedTo', 'display_name')
                        ->searchable()
                        ->nullable(),

                    Hidden::make('scheduled_by')
                        ->default(fn () => auth()->id()),
                ]),

                RichEditor::make('comments')
                    ->label('Comments')
                    ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link'])
                    ->columnSpan('full')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('WO ID')->sortable(),
                Tables\Columns\TextColumn::make('template.title')
                    ->label('Template')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('template.priority')
                    ->label('Priority')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('template.location.location_name')
                    ->label('Location')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('template.asset.asset_name')
                    ->label('Asset')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('schedule_start_date')
                    ->label('Scheduled')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->sortable(),
            ])
            ->filters([
                // Filters are handled by the custom Page queries, 
                // but you can add general filters here.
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
            'index' => Pages\ListPreventiveWorkOrders::route('/'),
            'create' => Pages\CreatePreventiveWorkOrder::route('/create'),
            'edit' => Pages\EditPreventiveWorkOrder::route('/{record}/edit'),
            'view' => Pages\ViewPreventiveWorkOrder::route('/{record}/view'),
        ];
    }
}