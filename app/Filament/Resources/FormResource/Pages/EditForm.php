<?php

namespace App\Filament\Resources\FormResource\Pages;

use App\Filament\Actions\PasswordConfirmDelete;
use App\Filament\Resources\FormResource;
use Filament\Resources\Pages\EditRecord;

class EditForm extends EditRecord
{
    protected static string $resource = FormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PasswordConfirmDelete::page(),
        ];
    }

    public function editCellAction(): \Filament\Actions\Action
    {
        return \Filament\Actions\Action::make('editCell')
            ->modalHeading('Edit Cell')
            ->form([
                \Filament\Forms\Components\Hidden::make('row'),
                \Filament\Forms\Components\Hidden::make('col'),

                \Filament\Forms\Components\Select::make('cell_type')
                    ->label('Cell Type')
                    ->options(['input' => 'Input Field', 'label' => 'Label / Static Text'])
                    ->default('input')
                    ->required(),

                \Filament\Forms\Components\Select::make('input_type')
                    ->label('Input Type')
                    ->options(['text' => 'Text', 'number' => 'Number', 'date' => 'Date', 'select' => 'Select', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'])
                    ->default('text')
                    ->visible(fn (\Filament\Forms\Get $get) => $get('cell_type') === 'input'),

                \Filament\Forms\Components\TextInput::make('field_name')
                    ->label('Field Name (ID)')
                    ->visible(fn (\Filament\Forms\Get $get) => $get('cell_type') === 'input'),

                \Filament\Forms\Components\TextInput::make('field_label')
                    ->label('Field Label'),

                \Filament\Forms\Components\TextInput::make('placeholder')
                    ->label('Placeholder')
                    ->visible(fn (\Filament\Forms\Get $get) => $get('cell_type') === 'input'),

                \Filament\Forms\Components\TextInput::make('select_options')
                    ->label('Options (comma separated)')
                    ->visible(fn (\Filament\Forms\Get $get) => $get('cell_type') === 'input' && $get('input_type') === 'select'),

                \Filament\Forms\Components\Toggle::make('required')
                    ->label('Required')
                    ->default(false),
            ])
            ->mountUsing(function (array $arguments) {
                $ri = (int) ($arguments['row'] ?? 0);
                $ci = (int) ($arguments['col'] ?? 0);

                $content = $this->form->getState('content') ?? [];
                if (is_string($content) && $content !== '') {
                    $content = json_decode($content, true) ?? [];
                }

                $cell = $content[$ri]['columns'][$ci] ?? null;

                return [
                    'row' => $ri,
                    'col' => $ci,
                    'cell_type' => $cell['cell_type'] ?? 'input',
                    'input_type' => $cell['input_type'] ?? 'text',
                    'field_name' => $cell['field_name'] ?? '',
                    'field_label' => $cell['label'] ?? '',
                    'placeholder' => $cell['placeholder'] ?? '',
                    'select_options' => isset($cell['options']) ? implode(', ', $cell['options']) : '',
                    'required' => (bool) ($cell['required'] ?? false),
                ];
            })
            ->action(function (array $data) {
                $ri = (int) ($data['row'] ?? 0);
                $ci = (int) ($data['col'] ?? 0);

                $content = $this->form->getState('content') ?? [];
                if (is_string($content) && $content !== '') {
                    $content = json_decode($content, true) ?? [];
                }

                $content[$ri]['columns'][$ci] = [
                    'cell_type' => $data['cell_type'] ?? 'input',
                    'input_type' => $data['input_type'] ?? 'text',
                    'field_name' => $data['field_name'] ?? '',
                    'label' => $data['field_label'] ?? '',
                    'placeholder' => $data['placeholder'] ?? '',
                    'required' => (bool) ($data['required'] ?? false),
                    'options' => array_values(array_filter(array_map('trim', explode(',', $data['select_options'] ?? '')))),
                ];

                $this->form->fill(['content' => json_encode(array_values($content))]);
            });
    }
}
