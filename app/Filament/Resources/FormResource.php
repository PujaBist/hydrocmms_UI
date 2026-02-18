<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages;
use App\Models\Form as FormModel;
use Filament\Forms;
use Filament\Forms\Form;
use App\Forms\Components\FormGridBuilder;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FormResource extends Resource
{
    protected static ?string $model = FormModel::class;

    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'Forms';
    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?int    $navigationSort  = 22;

    // ═══════════════════════════════════════════════════════════════════════
    // FORM
    // ═══════════════════════════════════════════════════════════════════════

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // ── Form Name + Description ────────────────────────────────
                Forms\Components\Grid::make(2)->schema([

                    Forms\Components\TextInput::make('name')
                        ->label('Form Name')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->toolbarButtons([
                            'bold','italic','underline','strike',
                            'bulletList','orderedList','link',
                            'blockquote','codeBlock',
                        ])
                        ->placeholder('Enter form description...')
                        ->columnSpan(1),
                ]),

                // ── Form Layout section (replaced by reusable component) ─────────────
                FormGridBuilder::make('content')
                    ->columnSpan('full'),

            ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // TABLE
    // ═══════════════════════════════════════════════════════════════════════

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('version')
                    ->sortable(),
                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Created By')->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')->date()->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListForms::route('/'),
            'create' => Pages\CreateForm::route('/create'),
            'edit'   => Pages\EditForm::route('/{record}/edit'),
        ];
    }
}