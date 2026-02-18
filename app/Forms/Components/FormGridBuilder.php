<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Field;

class FormGridBuilder extends Field
{
    protected string $view = 'filament.forms.components.form-grid-builder';

    protected function setUp(): void
    {
        parent::setUp();

        // Initialize with default grid structure
        $this->default(fn () => static::defaultGrid());

        // Ensure the state is treated as an array throughout the lifecycle
        $this->afterStateHydrated(static function (FormGridBuilder $component, $state) {
            if (blank($state)) {
                $component->state(static::defaultGrid());
                return;
            }

            // Handle both string (JSON) and array formats
            if (is_string($state)) {
                $component->state(json_decode($state, true) ?? static::defaultGrid());
            } elseif (is_array($state)) {
                $component->state($state);
            }
        });

        // Return array to Filament - model cast will handle JSON serialization
        $this->dehydrateStateUsing(static function ($state) {
            if (is_string($state)) {
                return json_decode($state, true) ?? [];
            }
            return is_array($state) ? $state : [];
        });
    }

    public static function defaultGrid(): array
    {
        return [
            ['columns' => [static::emptyCell(), static::emptyCell()]],
        ];
    }

    public static function emptyCell(): array
    {
        return [
            'cell_type'  => 'input',
            'input_type' => 'text',
            'field_name' => '',
            'label'      => '',
            'placeholder'=> '',
            'required'   => false,
            'validation' => [
                'min_length' => null,
                'max_length' => null,
                'min_value'  => null,
                'max_value'  => null,
                'step'       => null,
            ],
            'options'    => [],
            'content'    => '',
            'bold'       => false,
            'center'     => false,
        ];
    }
}