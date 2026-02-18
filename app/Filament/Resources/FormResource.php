<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages;
use App\Models\Form as FormModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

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

                // ── Form Layout section ────────────────────────────────────
                Forms\Components\Section::make('Form Layout')
                    ->schema([

                        // ── Toolbar: Add Row / Add Column ──────────────────
                        Forms\Components\Actions::make([

                            Forms\Components\Actions\Action::make('add_row')
                                ->label('+ Add Row')
                                ->color('warning')
                                ->action(function (Get $get, Set $set) {
                                    $rows     = self::decodeGrid($get('content'));
                                    $colCount = isset($rows[0]['columns'])
                                        ? count($rows[0]['columns'])
                                        : 2;
                                    $rows[] = ['columns' => array_fill(0, $colCount, self::emptyCell())];
                                    $set('content', self::encodeGrid($rows));
                                }),

                            Forms\Components\Actions\Action::make('add_column')
                                ->label('+ Add Column')
                                ->color('warning')
                                ->action(function (Get $get, Set $set) {
                                    $rows = self::decodeGrid($get('content'));
                                    foreach ($rows as $ri => $row) {
                                        $rows[$ri]['columns'][] = self::emptyCell();
                                    }
                                    $set('content', self::encodeGrid($rows));
                                }),

                        ])->columnSpan('full')->alignment(\Filament\Support\Enums\Alignment::Right),

                        // ── Grid display (Placeholder renders HTML) ────────
                        Forms\Components\Placeholder::make('grid_view')
                            ->label('')
                            ->content(fn (Get $get): HtmlString =>
                                new HtmlString(self::renderGrid(self::decodeGrid($get('content'))))
                            )
                            ->columnSpan('full'),

                        // ── Hidden field to persist the JSON ──────────────
                        Forms\Components\Hidden::make('content')
                            ->default(self::encodeGrid([
                                ['columns' => [self::emptyCell(), self::emptyCell()]],
                            ])),

                        // ══════════════════════════════════════════════════
                        // EDIT CELL MODAL  (hidden until a cell is clicked)
                        // Implemented as a collapsible Section that acts
                        // as a modal-replacement inside Filament.
                        // ══════════════════════════════════════════════════

                        // Hidden state to track which cell is being edited
                        Forms\Components\Hidden::make('_edit_row')->default(''),
                        Forms\Components\Hidden::make('_edit_col')->default(''),

                        // The "modal" panel — visible only when _edit_row/col are set
                        Forms\Components\Section::make('Edit Cell')
                            ->schema([

                                Forms\Components\Select::make('_cell_type')
                                    ->label('Cell Type')
                                    ->options(['input' => 'Input Field', 'label' => 'Label / Static Text'])
                                    ->default('input')
                                    ->live()
                                    ->columnSpan('full'),

                                Forms\Components\Select::make('_input_type')
                                    ->label('Input Type')
                                    ->options([
                                        'text'     => 'Text',
                                        'number'   => 'Number',
                                        'date'     => 'Date',
                                        'select'   => 'Select',
                                        'textarea' => 'Textarea',
                                        'checkbox' => 'Checkbox',
                                    ])
                                    ->default('text')
                                    ->live()
                                    ->visible(fn (Get $get) => $get('_cell_type') === 'input')
                                    ->columnSpan('full'),

                                Forms\Components\TextInput::make('_field_name')
                                    ->label('Field Name (ID)')
                                    ->placeholder('key_name')
                                    ->visible(fn (Get $get) => $get('_cell_type') === 'input')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('_field_label')
                                    ->label('Field Label')
                                    ->placeholder('Display Label')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('_placeholder')
                                    ->label('Placeholder Text')
                                    ->placeholder('Enter placeholder...')
                                    ->visible(fn (Get $get) => $get('_cell_type') === 'input')
                                    ->columnSpan('full'),

                                // Text Validation
                                Forms\Components\Fieldset::make('Text Validation')
                                    ->schema([
                                        Forms\Components\TextInput::make('_min_length')
                                            ->label('Min Length')
                                            ->numeric()
                                            ->placeholder('Min')
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('_max_length')
                                            ->label('Max Length')
                                            ->numeric()
                                            ->placeholder('Max')
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('_pattern')
                                            ->label('Pattern (Regex)')
                                            ->placeholder('e.g. [A-Za-z]+')
                                            ->columnSpan('full'),
                                    ])
                                    ->columns(2)
                                    ->visible(fn (Get $get) =>
                                        $get('_cell_type') === 'input' &&
                                        in_array($get('_input_type'), ['text', 'textarea'])
                                    )
                                    ->columnSpan('full'),

                                // Number Validation
                                Forms\Components\Fieldset::make('Number Validation')
                                    ->schema([
                                        Forms\Components\TextInput::make('_min_value')
                                            ->label('Min Value')
                                            ->numeric()
                                            ->placeholder('Min')
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('_max_value')
                                            ->label('Max Value')
                                            ->numeric()
                                            ->placeholder('Max')
                                            ->columnSpan(1),
                                    ])
                                    ->columns(2)
                                    ->visible(fn (Get $get) =>
                                        $get('_cell_type') === 'input' &&
                                        $get('_input_type') === 'number'
                                    )
                                    ->columnSpan('full'),

                                // Select Options
                                Forms\Components\TextInput::make('_select_options')
                                    ->label('Options (comma-separated)')
                                    ->placeholder('Option 1, Option 2, Option 3')
                                    ->visible(fn (Get $get) =>
                                        $get('_cell_type') === 'input' &&
                                        $get('_input_type') === 'select'
                                    )
                                    ->columnSpan('full'),

                                Forms\Components\Toggle::make('_required')
                                    ->label('Required')
                                    ->default(false)
                                    ->visible(fn (Get $get) => $get('_cell_type') === 'input')
                                    ->columnSpan('full'),

                                // Save Cell / Close buttons
                                Forms\Components\Actions::make([

                                    Forms\Components\Actions\Action::make('close_modal')
                                        ->label('Close')
                                        ->color('gray')
                                        ->action(function (Set $set) {
                                            self::clearModalState($set);
                                        }),

                                    Forms\Components\Actions\Action::make('save_cell')
                                        ->label('Save')
                                        ->color('primary')
                                        ->action(function (Get $get, Set $set) {
                                            $ri   = (int) $get('_edit_row');
                                            $ci   = (int) $get('_edit_col');
                                            $rows = self::decodeGrid($get('content'));

                                            $rows[$ri]['columns'][$ci] = [
                                                'cell_type'   => $get('_cell_type') ?? 'input',
                                                'input_type'  => $get('_input_type') ?? 'text',
                                                'field_name'  => $get('_field_name') ?? '',
                                                'label'       => $get('_field_label') ?? '',
                                                'placeholder' => $get('_placeholder') ?? '',
                                                'required'    => (bool) ($get('_required') ?? false),
                                                'validation'  => [
                                                    'min_length' => $get('_min_length') ?? '',
                                                    'max_length' => $get('_max_length') ?? '',
                                                    'pattern'    => $get('_pattern') ?? '',
                                                    'min_value'  => $get('_min_value') ?? '',
                                                    'max_value'  => $get('_max_value') ?? '',
                                                ],
                                                'options' => array_values(array_filter(
                                                    array_map('trim', explode(',', $get('_select_options') ?? ''))
                                                )),
                                            ];

                                            $set('content', self::encodeGrid($rows));
                                            self::clearModalState($set);
                                        }),

                                    // Remove Row button (inside the modal)
                                    Forms\Components\Actions\Action::make('remove_row')
                                        ->label('Remove Row')
                                        ->color('danger')
                                        ->action(function (Get $get, Set $set) {
                                            $ri   = (int) $get('_edit_row');
                                            $rows = self::decodeGrid($get('content'));
                                            unset($rows[$ri]);
                                            $set('content', self::encodeGrid(array_values($rows)));
                                            self::clearModalState($set);
                                        }),

                                    // Remove Column button (inside the modal)
                                    Forms\Components\Actions\Action::make('remove_column')
                                        ->label('Remove Column')
                                        ->color('danger')
                                        ->action(function (Get $get, Set $set) {
                                            $ci   = (int) $get('_edit_col');
                                            $rows = self::decodeGrid($get('content'));
                                            foreach ($rows as $ri => $row) {
                                                unset($rows[$ri]['columns'][$ci]);
                                                $rows[$ri]['columns'] = array_values($rows[$ri]['columns']);
                                            }
                                            $set('content', self::encodeGrid($rows));
                                            self::clearModalState($set);
                                        }),

                                ])->columnSpan('full'),

                            ])
                            ->columns(2)
                            ->collapsible()
                            ->collapsed(fn (Get $get): bool => $get('_edit_row') === '' || $get('_edit_row') === null)
                            ->columnSpan('full'),

                    ])
                    ->columns(1)
                    ->collapsed(false),

            ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════════════════

    private static function emptyCell(): array
    {
        return [
            'cell_type'   => 'input',
            'input_type'  => 'text',
            'field_name'  => '',
            'label'       => '',
            'placeholder' => '',
            'required'    => false,
            'validation'  => [
                'min_length' => '',
                'max_length' => '',
                'pattern'    => '',
                'min_value'  => '',
                'max_value'  => '',
            ],
            'options' => [],
        ];
    }

    private static function decodeGrid(mixed $value): array
    {
        if (is_array($value)) return $value;
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) return $decoded;
        }
        return [['columns' => [self::emptyCell(), self::emptyCell()]]];
    }

    private static function encodeGrid(array $rows): string
    {
        return json_encode(array_values($rows));
    }

    private static function clearModalState(Set $set): void
    {
        $set('_edit_row',      '');
        $set('_edit_col',      '');
        $set('_cell_type',     'input');
        $set('_input_type',    'text');
        $set('_field_name',    '');
        $set('_field_label',   '');
        $set('_placeholder',   '');
        $set('_required',      false);
        $set('_min_length',    '');
        $set('_max_length',    '');
        $set('_pattern',       '');
        $set('_min_value',     '');
        $set('_max_value',     '');
        $set('_select_options','');
    }

    /**
     * Renders the spreadsheet grid as HTML.
     * Each cell is a Filament Action trigger — clicking it sets the hidden
     * _edit_row / _edit_col fields and opens the Edit Cell panel below.
     *
     * Because Filament Placeholder content is read-only HTML, we embed
     * Alpine.js click handlers that dispatch Livewire events to set
     * the _edit_row and _edit_col state, then collapse/expand the modal.
     */
    private static function renderGrid(array $rows): string
    {
        if (empty($rows)) {
            return '<p class="text-sm text-gray-400 italic">No rows yet. Click "+ Add Row" above.</p>';
        }

        $colCount = count($rows[0]['columns'] ?? []);

        $html  = '<div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">';
        $html .= '<table class="w-full border-collapse text-sm">';

        // ── Header (dark background with Remove per column) ────────────────
        $html .= '<thead><tr>';
        for ($c = 0; $c < $colCount; $c++) {
            $html .= '<th class="bg-slate-700 text-white px-4 py-2.5 border border-slate-600 font-medium text-left">';
            $html .= '<div class="flex items-center justify-between gap-3">';
            $html .= '<span class="text-xs tracking-wide opacity-80">Column ' . ($c + 1) . '</span>';
            // Remove column button — triggers the _edit_col hidden field update
            // We encode the column index into a data attribute for Alpine to pick up
            $html .= '<button type="button"
                               data-col="' . $c . '"
                               onclick="removeColAction(this)"
                               class="text-xs bg-rose-500 hover:bg-rose-600 text-white
                                      px-2 py-0.5 rounded transition-colors font-normal">
                               Remove
                       </button>';
            $html .= '</div></th>';
        }
        $html .= '<th class="bg-slate-700 w-10 border border-slate-600"></th>';
        $html .= '</tr></thead>';

        // ── Body rows ──────────────────────────────────────────────────────
        $html .= '<tbody>';
        foreach ($rows as $ri => $row) {
            $html .= '<tr class="group">';
            foreach (($row['columns'] ?? []) as $ci => $cell) {
                $label    = htmlspecialchars($cell['label'] ?: 'Click to edit');
                $required = ($cell['required'] ?? false) ? ' <span class="text-rose-500">*</span>' : '';
                $html .= '<td data-row="' . $ri . '" data-col="' . $ci . '"
                              onclick="openCellEditor(this)"
                              class="border border-gray-200 px-4 py-2.5 bg-white
                                     hover:bg-primary-50 cursor-pointer transition-colors min-w-[160px]">';
                $html .= '<span class="text-gray-500 text-xs">' . $label . $required . '</span>';
                $html .= '</td>';
            }
            // Row remove (×)
            $html .= '<td class="border border-gray-200 bg-white text-center w-10">';
            $html .= '<button type="button"
                               data-row="' . $ri . '"
                               onclick="removeRowAction(this)"
                               class="text-rose-400 hover:text-rose-600 font-bold text-lg leading-none transition-colors">
                               &times;
                       </button>';
            $html .= '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div>';

        // ── Alpine/JS bridge ───────────────────────────────────────────────
        // These tiny functions find the hidden Filament inputs by their wire:model
        // name and set values so Livewire picks them up, then trigger the
        // Filament "Edit Cell" section to expand.
        $html .= <<<'JS'
<script>
function filamentSet(key, value) {
    // Filament v3 renders hidden inputs with id="data.KEY"
    const el = document.getElementById('data.' + key);
    if (!el) return;
    const nativeInput = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value');
    nativeInput.set.call(el, value);
    el.dispatchEvent(new Event('input', { bubbles: true }));
}

function openCellEditor(td) {
    const ri = td.dataset.row;
    const ci = td.dataset.col;

    // Try to open the Filament Action modal (preferred) by mounting the
    // `editCell` action on the page's Livewire component. Fall back to the
    // inline modal-panel approach if Livewire / action is not available.
    try {
        const contentInput = document.getElementById('data.content');
        const compEl = contentInput ? contentInput.closest('[wire:id]') : null;
        const compId = compEl ? compEl.getAttribute('wire:id') : null;

        if (compId && window.Livewire && Livewire.find(compId)) {
            Livewire.find(compId).call('mountAction', 'editCell', { row: parseInt(ri, 10), col: parseInt(ci, 10) });

            return;
        }
    } catch (err) {
        // ignore and fall back
        console.warn(err);
    }

    // fallback: set hidden fields (existing behavior)
    filamentSet('_edit_row', ri);
    filamentSet('_edit_col', ci);

    setTimeout(() => {
        const section = document.querySelector('[data-filament-section="Edit Cell"]');
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }, 300);
}

function removeRowAction(btn) {
    const ri = btn.dataset.row;
    filamentSet('_edit_row', ri);
    filamentSet('_edit_col', '0');
    // Trigger remove_row action after state is set
    setTimeout(() => {
        const removeBtn = document.querySelector('[wire\\:click*="remove_row"]') ||
                          document.querySelector('button[id*="remove_row"]');
        if (removeBtn) removeBtn.click();
    }, 200);
}

function removeColAction(btn) {
    const ci = btn.dataset.col;
    filamentSet('_edit_row', '0');
    filamentSet('_edit_col', ci);
    setTimeout(() => {
        const removeBtn = document.querySelector('[wire\\:click*="remove_column"]') ||
                          document.querySelector('button[id*="remove_column"]');
        if (removeBtn) removeBtn.click();
    }, 200);
}
</script>
JS;

        return $html;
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
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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