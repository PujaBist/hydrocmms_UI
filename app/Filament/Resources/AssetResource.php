<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetResource\Pages;
use App\Filament\Resources\AssetResource\RelationManagers;
use App\Models\Asset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'Assets';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?int    $navigationSort  = 21;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('asset_name')
                    ->label('Asset Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\RichEditor::make('description')
                    ->label('Description')
                    ->nullable(),

                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\Select::make('asset_type_id')
                            ->label('Asset Type')
                            ->relationship('assetType', 'type_name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('type_name')
                                    ->label('Type Name')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->createOptionUsing(function (array $data) {
                                return \App\Models\AssetType::create($data)->getKey();
                            })
                            ->editOptionForm([
                                Forms\Components\TextInput::make('type_name')
                                    ->label('Type Name')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->nullable(),

                        Forms\Components\Select::make('asset_condition')
                            ->label('Condition')
                            ->options([
                                'active' => 'Active',
                                'scrap' => 'Scrap',
                            ])
                            ->default('active')
                            ->required(),
                    ]),

                // Location (parent + sublocation)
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

                Forms\Components\FileUpload::make('image_url')
                    ->label('Product Image')
                    ->image()
                    ->directory('assets')
                    ->preserveFilenames()
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset_name')
                    ->label('Asset Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('assetType.type_name')
                    ->label('Asset Type')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('asset_condition')
                    ->label('Condition')
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : null)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('location.location_name')
                    ->label('Location')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            'index' => Pages\ListAssets::route('/'),
            'create' => Pages\CreateAsset::route('/create'),
            'edit' => Pages\EditAsset::route('/{record}/edit'),
        ];
    }
}
