<?php

namespace App\Filament\Resources\FormResource\Pages;

use App\Filament\Resources\FormResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\MaxWidth;

class CreateForm extends CreateRecord
{
    protected static string $resource = FormResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by_id'] = auth()->id();

        return $data;
    }

    // Action modal used to edit a single cell (opened from the grid placeholder)
    public function editCellAction(): Actions\Action
    {
        return Actions\Action::make('editCell')
            ->modalHeading('Edit Cell')
            ->modalWidth(MaxWidth::Small)
            ->form([
                Forms\Components\Hidden::make('row'),
                Forms\Components\Hidden::make('col'),

                Forms\Components\Select::make('cell_type')
                    ->label('Cell Type')
                    ->options(['input' => 'Input Field', 'label' => 'Label / Static Text'])
                    ->default('input')
                    ->required(),

                Forms\Components\Select::make('input_type')
                    ->label('Input Type')
                    ->options(['text' => 'Text', 'number' => 'Number', 'date' => 'Date', 'select' => 'Select', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'])
                    ->default('text')
                    ->visible(fn (Get $get) => $get('cell_type') === 'input'),

                Forms\Components\TextInput::make('field_name')
                    ->label('Field Name (ID)')
                    ->visible(fn (Get $get) => $get('cell_type') === 'input'),

                Forms\Components\TextInput::make('field_label')
                    ->label('Field Label'),

                Forms\Components\TextInput::make('placeholder')
                    ->label('Placeholder')
                    ->visible(fn (Get $get) => $get('cell_type') === 'input'),

                Forms\Components\TextInput::make('select_options')
                    ->label('Options (comma separated)')
                    ->visible(fn (Get $get) => $get('cell_type') === 'input' && $get('input_type') === 'select'),

                Forms\Components\Toggle::make('required')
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
