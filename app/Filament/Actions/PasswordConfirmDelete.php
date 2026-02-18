<?php

namespace App\Filament\Actions;

use Filament\Actions\DeleteAction as PageDeleteAction;
use Filament\Tables\Actions\DeleteAction as TableDeleteAction;
use Filament\Forms;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Reusable delete action that requires the current user's password to confirm.
 *
 * Usage:
 * - For page/header actions:  PasswordConfirmDelete::page()
 * - For table row actions:   PasswordConfirmDelete::table()
 */
class PasswordConfirmDelete
{
    public static function page(string $name = 'delete'): PageDeleteAction
    {
        return PageDeleteAction::make($name)
            ->modalDescription('Enter your password to confirm deletion')
            ->form([
                Forms\Components\TextInput::make('password')
                    ->label('Your password')
                    ->password()
                    ->required()
                    ->minLength(6),
            ])
            ->before(function (PageDeleteAction $action) {
                $data = $action->getFormData();

                $currentUser = auth()->user();

                if (! $currentUser || ! Hash::check($data['password'] ?? '', $currentUser->password)) {
                    throw ValidationException::withMessages([
                        'password' => 'The provided password is incorrect.',
                    ]);
                }
            });
    }

    public static function table(string $name = 'delete'): TableDeleteAction
    {
        return TableDeleteAction::make($name)
            ->modalDescription('Enter your password to confirm deletion')
            ->form([
                Forms\Components\TextInput::make('password')
                    ->label('Your password')
                    ->password()
                    ->required()
                    ->minLength(6),
            ])
            ->before(function (TableDeleteAction $action) {
                $data = $action->getFormData();

                $currentUser = auth()->user();

                if (! $currentUser || ! Hash::check($data['password'] ?? '', $currentUser->password)) {
                    throw ValidationException::withMessages([
                        'password' => 'The provided password is incorrect.',
                    ]);
                }
            });
    }
}
