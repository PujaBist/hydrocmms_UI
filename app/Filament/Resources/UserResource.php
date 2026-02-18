<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'User Management';
    protected static ?string $navigationIcon  = 'heroicon-o-users';   // optional
    protected static ?int    $navigationSort  = 1;                   // optional ordering

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    // Username (maps to `name` column)
                    Forms\Components\TextInput::make('name')
                        ->label('Username')
                        ->required()
                        ->maxLength(255)
                        ->unique(
                            table: 'users',
                            column: 'name',
                            ignoreRecord: true
                        ),

                    // Display name
                    Forms\Components\TextInput::make('display_name')
                        ->label('Display Name')
                        ->required()
                        ->maxLength(100),

                    // Email address
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->label('Email Address')
                        ->required()
                        ->maxLength(255)
                        ->unique(
                            table: 'users',
                            column: 'email',
                            ignoreRecord: true
                        ),

                    // Password (required on create, optional on edit)
                    Forms\Components\TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->maxLength(255)
                        ->required(fn ($get) => $get('id') === null)
                        ->dehydrated(fn($state) => filled($state))
                        ->dehydrateStateUsing(fn($state) => $state ? Hash::make($state) : null),

                    // Phone number
                    Forms\Components\TextInput::make('phone')
                        ->label('Phone No.')
                        ->tel()
                        ->maxLength(20)
                        ->columnSpan(1),

                    // Roles (checkbox list from roles relationship)
                    Forms\Components\CheckboxList::make('roles')
                        ->relationship('roles', 'name')
                        ->columns(2)
                        ->columnSpan(2),

                    // Department (single dropdown)
                    Forms\Components\Select::make('department_id')
                        ->label('Department')
                        ->relationship('department', 'name')
                        ->searchable()
                        ->preload()
                        ->columnSpan(2),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('display_name')
                    ->label('Display name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Department')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TagsColumn::make('roles.name')
                    ->label('Roles')
                    ->separator(','),

                Tables\Columns\TextColumn::make('created_at')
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
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
