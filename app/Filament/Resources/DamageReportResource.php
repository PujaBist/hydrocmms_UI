<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DamageReportResource\Pages;
use App\Filament\Resources\DamageReportResource\RelationManagers;
use App\Models\DamageReport;
use App\Models\Consumable;
use App\Models\ExtraItem;
use App\Models\Tackle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Support\Enums\Alignment;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DamageReportResource extends Resource
{
    protected static ?string $model = DamageReport::class;
    protected static ?string $navigationGroup = 'Movements';
    protected static ?string $navigationLabel = 'Damage Report';
    protected static ?string $navigationIcon = 'heroicon-o-wrench';
    protected static ?int    $navigationSort  = 28;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('reported_by_id')->default(fn () => auth()->id()),

                RichEditor::make('description')
                    ->label('Description of Damage')
                    ->required(),

                FileUpload::make('image_url')
                    ->label('Upload Image (Optional)')
                    ->image()
                    ->directory('damage_reports')
                    ->preserveFilenames()
                    ->nullable(),

                Repeater::make('items')
                    ->relationship('damageReportables')
                    ->label('Damaged Items (to Write-off)')
                    ->schema([
                        Select::make('reportable_type')
                            ->label('Category')
                            ->options([
                                Consumable::class => 'Consumable',
                                ExtraItem::class => 'Spare Part',
                                Tackle::class => 'Tool / Equipment',
                            ])
                            ->reactive()
                            ->required()
                            ->columnSpan(1),

                        Select::make('reportable_id')
                            ->label('Item')
                            ->options(fn (callable $get) => match ($get('reportable_type')) {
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
                Tables\Columns\TextColumn::make('report_number')->label('Ref')->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(60)
                    ->html(),
                Tables\Columns\TextColumn::make('reportedBy.name')->label('Reported By')->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => [
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ][$state] ?? $state)
                    ->colors(['pending' => 'warning','approved' => 'success','rejected' => 'danger'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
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
            'index' => Pages\ListDamageReports::route('/'),
            'create' => Pages\CreateDamageReport::route('/create'),
            'edit' => Pages\EditDamageReport::route('/{record}/edit'),
        ];
    }
}
