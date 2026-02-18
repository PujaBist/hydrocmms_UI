@php
    $defaultGrid = \App\Forms\Components\FormGridBuilder::defaultGrid();
    $emptyCell = \App\Forms\Components\FormGridBuilder::emptyCell();
    $currentState = $getState() ?? $defaultGrid;
    $statePath = $getStatePath();
@endphp

<script>
    window.__formGridState = @json(['grid' => $currentState, 'empty' => $emptyCell, 'path' => $statePath]);
</script>

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            grid: window.__formGridState.grid,
            defaultCell: window.__formGridState.empty,
            statePath: window.__formGridState.path,
            editRow: null,
            editCol: null,
            modalOpen: false,
            editing: null,
            init() {
                if (!this.grid || !Array.isArray(this.grid)) {
                    this.grid = [{ columns: [this.defaultCell, this.defaultCell] }];
                }
            },
            updateState() {
                $wire.$set(this.statePath, JSON.stringify(this.grid));
            },
            addRow() {
                const colCount = this.grid[0]?.columns?.length ?? 2;
                const cells = Array.from({ length: colCount }, () => JSON.parse(JSON.stringify(this.defaultCell)));
                this.grid.push({ columns: cells });
                this.updateState();
            },
            addColumn() {
                this.grid.forEach(row => {
                    row.columns.push(JSON.parse(JSON.stringify(this.defaultCell)));
                });
                this.updateState();
            },
            removeRow(r) {
                if (this.grid.length <= 1) return;
                this.grid.splice(r, 1);
                this.updateState();
            },
            removeColumn(c) {
                if (this.grid[0].columns.length <= 1) return;
                this.grid.forEach(row => row.columns.splice(c, 1));
                this.updateState();
            },
            openEditor(r, c) {
                this.editRow = r;
                this.editCol = c;
                const cell = this.grid[r].columns[c];
                this.editing = JSON.parse(JSON.stringify(cell));
                this.editing.options_str = (this.editing.options || []).join(', ');
                this.modalOpen = true;
            },
            saveCell() {
                if (this.editing.cell_type === 'input' && this.editing.input_type === 'select') {
                    this.editing.options = this.editing.options_str.split(',').map(s => s.trim()).filter(Boolean);
                }
                this.grid[this.editRow].columns[this.editCol] = JSON.parse(JSON.stringify(this.editing));
                this.updateState();
                this.closeModal();
            },
            closeModal() {
                this.modalOpen = false;
                this.editing = null;
            }
        }"
        style="position: relative; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem; display: flex; flex-direction: column; gap: 1rem;"
    >
        {{-- Toolbar --}}
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; position: relative; z-index: 10;">
            <button
                type="button"
                @click="addRow()"
                style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background-color: #f59e0b; color: #ffffff; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.15); transition: background-color 150ms;"
                @mouseenter="$el.style.backgroundColor='#d97706'"
                @mouseleave="$el.style.backgroundColor='#f59e0b'"
            >
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Row
            </button>

            <button
                type="button"
                @click="addColumn()"
                style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background-color: #059669; color: #ffffff; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.15); transition: background-color 150ms;"
                @mouseenter="$el.style.backgroundColor='#047857'"
                @mouseleave="$el.style.backgroundColor='#059669'"
            >
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Column
            </button>
        </div>

        {{-- Grid Table --}}
        <div style="overflow-x: auto; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background-color: #e5e7eb;">
                        <template x-for="(_, ci) in (grid[0]?.columns ?? [])" :key="ci">
                            <th style="padding: 0.75rem; position: relative; border-bottom: 1px solid #d1d5db; border-right: 1px solid #d1d5db; min-width: 200px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span
                                        x-text="'Col ' + (ci + 1)"
                                        style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #4b5563;"
                                    ></span>
                                    <button
                                        type="button"
                                        @click="grid[0].columns.length > 1 && removeColumn(ci)"
                                        :style="grid[0]?.columns?.length <= 1
                                            ? 'opacity: 0.4; cursor: not-allowed; pointer-events: none; background-color: #dc2626; color: white; padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; border: none;'
                                            : 'opacity: 1; cursor: pointer; background-color: #dc2626; color: white; padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; border: none; box-shadow: 0 1px 2px rgba(0,0,0,0.1);'"
                                        @mouseenter="grid[0].columns.length > 1 && ($el.style.backgroundColor = '#b91c1c')"
                                        @mouseleave="$el.style.backgroundColor = '#dc2626'"
                                        aria-label="Remove column"
                                    >
                                        <svg style="width:0.75rem;height:0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                        <span>Remove</span>
                                    </button>
                                </div>
                            </th>
                        </template>
                        {{-- Row action header --}}
                        <th style="width: 3rem; background-color: #f3f4f6; border-bottom: 1px solid #d1d5db;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, ri) in grid" :key="ri">
                        <tr>
                            <template x-for="(cell, ci) in row.columns" :key="ci">
                                <td
                                    @click="openEditor(ri, ci)"
                                    style="padding: 1rem; border-bottom: 1px solid #f3f4f6; border-right: 1px solid #f3f4f6; cursor: pointer; transition: background-color 150ms;"
                                    @mouseenter="$el.style.backgroundColor='#eff6ff'"
                                    @mouseleave="$el.style.backgroundColor=''"
                                >
                                    <div style="min-height: 40px; display: flex; align-items: center; justify-content: center;">

                                        <template x-if="!cell.label && !cell.content">
                                            <span style="color: #9ca3af; font-size: 0.75rem; font-style: italic;">Empty Cell</span>
                                        </template>

                                        <template x-if="cell.cell_type === 'input' && cell.label">
                                            <div style="width: 100%;">
                                                <span
                                                    x-text="cell.input_type"
                                                    style="font-size: 0.625rem; font-weight: 700; text-transform: uppercase; color: #2563eb;"
                                                ></span>
                                                <div
                                                    x-text="cell.label"
                                                    style="font-size: 0.875rem; font-weight: 500; color: #111827; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                                ></div>
                                            </div>
                                        </template>

                                        <template x-if="cell.cell_type === 'label' && cell.content">
                                            <div
                                                x-text="cell.content"
                                                :style="(cell.bold ? 'font-weight:700;' : '') + (cell.center ? 'text-align:center; width:100%;' : '')"
                                                style="font-size: 0.875rem; color: #4b5563;"
                                            ></div>
                                        </template>

                                    </div>
                                </td>
                            </template>

                            {{-- Remove row button --}}
                            <td style="padding: 0.5rem; text-align: center; border-bottom: 1px solid #f3f4f6;">
                                <button
                                    type="button"
                                    @click="removeRow(ri)"
                                    :style="grid.length <= 1
                                        ? 'width:2rem; height:2rem; background-color:#dc2626; color:white; border:none; border-radius:0.375rem; font-weight:bold; font-size:1.125rem; display:inline-flex; align-items:center; justify-content:center; opacity:0.4; cursor:not-allowed;'
                                        : 'width:2rem; height:2rem; background-color:#dc2626; color:white; border:none; border-radius:0.375rem; font-weight:bold; font-size:1.125rem; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 1px 2px rgba(0,0,0,0.1);'"
                                    :disabled="grid.length <= 1"
                                    @mouseenter="grid.length > 1 && ($el.style.backgroundColor = '#b91c1c')"
                                    @mouseleave="$el.style.backgroundColor = '#dc2626'"
                                    aria-label="Remove row"
                                >&times;</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Cell Editor Modal --}}
        <template x-if="modalOpen">
            <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem;">
            {{-- Backdrop --}}
            <div
                @click="closeModal()"
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(17,24,39,0.7); z-index: 9999;"
            ></div>

            {{-- Modal Panel --}}
            <div
                style="background-color: #ffffff; border-radius: 1rem; box-shadow: 0 25px 50px rgba(0,0,0,0.25); max-width: 36rem; width: 100%; position: relative; z-index: 10000; overflow: hidden; border: 1px solid #e5e7eb;"
            >
                {{-- Modal Header --}}
                <div style="padding: 1rem 1.5rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background-color: #f9fafb;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #111827; margin: 0;">Configure Cell</h3>
                    <button
                        type="button"
                        @click="closeModal()"
                        style="color: #9ca3af; background: none; border: none; font-size: 1.5rem; cursor: pointer; line-height: 1;"
                        @mouseenter="$el.style.color='#374151'"
                        @mouseleave="$el.style.color='#9ca3af'"
                    >&times;</button>
                </div>

                {{-- Modal Body --}}
                <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; max-height: 70vh; overflow-y: auto;">

                    {{-- Cell Mode --}}
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Cell Mode</label>
                        <select
                            x-model="editing.cell_type"
                            style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827;"
                        >
                            <option value="input">User Input Field</option>
                            <option value="label">Static Text / Header</option>
                        </select>
                    </div>

                    {{-- Input Field Options --}}
                    <template x-if="editing && editing.cell_type === 'input'">
                        <div style="display: flex; flex-direction: column; gap: 1rem; padding-top: 0.75rem; border-top: 1px solid #e5e7eb;">

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div>
                                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Field Type</label>
                                    <select
                                        x-model="editing.input_type"
                                        style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827;"
                                    >
                                        <option value="text">Short Text</option>
                                        <option value="number">Number</option>
                                        <option value="date">Date</option>
                                        <option value="select">Dropdown</option>
                                        <option value="textarea">Long Text</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Field Key (ID)</label>
                                    <input
                                        type="text"
                                        x-model="editing.field_name"
                                        placeholder="e.g. machine_temp"
                                        style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827; box-sizing: border-box;"
                                    >
                                </div>
                            </div>

                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Display Label</label>
                                <input
                                    type="text"
                                    x-model="editing.label"
                                    placeholder="e.g. Temperature"
                                    style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827; box-sizing: border-box;"
                                >
                            </div>

                            <template x-if="editing.input_type === 'select'">
                                <div>
                                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Dropdown Options</label>
                                    <input
                                        type="text"
                                        x-model="editing.options_str"
                                        placeholder="Good, Bad, Average"
                                        style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827; box-sizing: border-box;"
                                    >
                                    <p style="font-size: 0.625rem; color: #9ca3af; margin-top: 0.25rem;">Separate options with commas</p>
                                </div>
                            </template>

                        </div>
                    </template>

                    {{-- Label / Static Text Options --}}
                    <template x-if="editing && editing.cell_type === 'label'">
                        <div style="display: flex; flex-direction: column; gap: 1rem; padding-top: 0.75rem; border-top: 1px solid #e5e7eb;">
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #6b7280; margin-bottom: 0.25rem;">Static Content</label>
                                <textarea
                                    x-model="editing.content"
                                    rows="3"
                                    style="width: 100%; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; color: #111827; box-sizing: border-box; resize: vertical;"
                                ></textarea>
                            </div>
                            <div style="display: flex; gap: 1.5rem;">
                                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #4b5563; cursor: pointer;">
                                    <input type="checkbox" x-model="editing.bold" style="border-radius: 0.25rem; accent-color: #2563eb;">
                                    Bold Text
                                </label>
                                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #4b5563; cursor: pointer;">
                                    <input type="checkbox" x-model="editing.center" style="border-radius: 0.25rem; accent-color: #2563eb;">
                                    Center Align
                                </label>
                            </div>
                        </div>
                    </template>

                </div>

                {{-- Modal Footer --}}
                <div style="padding: 1rem 1.5rem; background-color: #f9fafb; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end; gap: 0.75rem;">
                    <button
                        type="button"
                        @click="closeModal()"
                        style="padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 700; color: #6b7280; background: none; border: none; cursor: pointer; transition: color 150ms;"
                        @mouseenter="$el.style.color='#374151'"
                        @mouseleave="$el.style.color='#6b7280'"
                    >Cancel</button>
                    <button
                        type="button"
                        @click="saveCell()"
                        style="padding: 0.5rem 1.5rem; background-color: #2563eb; color: #ffffff; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: background-color 150ms;"
                        @mouseenter="$el.style.backgroundColor='#1d4ed8'"
                        @mouseleave="$el.style.backgroundColor='#2563eb'"
                    >Apply Changes</button>
                </div>

            </div>
        </template>

    </div>
</x-dynamic-component>