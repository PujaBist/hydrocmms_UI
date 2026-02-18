@php
    $workOrder = $workOrder ?? null;
    $selectedForms = $selectedForms ?? [];
    
    // Get forms from the workOrderForms relationship
    $forms = $workOrder?->workOrderForms ?? collect();
@endphp

<div class="space-y-6">
    <!-- Work Order Overview -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-xl font-bold text-gray-900">Work Order Overview</h2>
        <div class="grid grid-cols-2 gap-6 sm:grid-cols-3">
            <div>
                <p class="text-sm font-medium text-gray-600">Work Order ID</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->id ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Status</p>
                <p class="text-lg font-semibold">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                        style="
                            background-color: {{ match($workOrder?->status) {
                                'open' => '#dbeafe',
                                'closed' => '#dcfce7',
                                'verified' => '#dcfce7',
                                default => '#f3f4f6',
                            } }};
                            color: {{ match($workOrder?->status) {
                                'open' => '#0c4a6e',
                                'closed' => '#166534',
                                'verified' => '#166534',
                                default => '#374151',
                            } }};
                        "
                    >
                        {{ ucfirst($workOrder?->status ?? 'N/A') }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Title</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->title ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Priority</p>
                <p class="text-lg font-semibold">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                        style="
                            background-color: {{ match($workOrder?->priority) {
                                'immediate' => '#fee2e2',
                                'high' => '#fef3c7',
                                'normal' => '#dbeafe',
                                default => '#f3f4f6',
                            } }};
                            color: {{ match($workOrder?->priority) {
                                'immediate' => '#991b1b',
                                'high' => '#92400e',
                                'normal' => '#0c4a6e',
                                default => '#374151',
                            } }};
                        "
                    >
                        {{ ucfirst($workOrder?->priority ?? 'N/A') }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Fault Date</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $workOrder?->fault_date?->format('M d, Y H:i') ?? 'Not set' }}
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Location</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->location?->location_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Sublocation</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->subLocation?->location_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Asset</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->asset?->asset_name ?? 'Not assigned' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Observed By</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->observedBy?->display_name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Fault Description -->
    @if($workOrder?->description)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Fault Description</h2>
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $workOrder->description !!}
            </div>
        </div>
    @endif

    <!-- Instructions -->
    @if($workOrder?->instruction)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Instructions</h2>
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $workOrder->instruction !!}
            </div>
        </div>
    @endif

    <!-- Safety Measures -->
    @if($workOrder?->safety_measures)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Safety Measures</h2>
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $workOrder->safety_measures !!}
            </div>
        </div>
    @endif

    <!-- Resources Section -->
    @php
        $resources = $workOrder?->resources ?? [];
        $tools = $resources['tools'] ?? [];
        $consumables = $resources['consumables'] ?? [];
        $spares = $resources['spares'] ?? [];
    @endphp

    <!-- Tools / Equipment -->
    @if(count($tools) > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Tools / Equipment</h2>
            <div class="space-y-3">
                @foreach($tools as $tool)
                    @php
                        $tackle = \App\Models\Tackle::find($tool['tool_id'] ?? $tool['id'] ?? null);
                    @endphp
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $tackle?->name ?? 'Tool' !!}</p>
                            <p class="text-sm text-gray-600">Code: {{ $tackle?->inventory_code ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $tool['qty'] ?? 1 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Consumables -->
    @if(count($consumables) > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Consumables</h2>
            <div class="space-y-3">
                @foreach($consumables as $consumable)
                    @php
                        $consumableItem = \App\Models\Consumable::find($consumable['consumable_id'] ?? null);
                    @endphp
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $consumableItem?->name ?? 'Consumable' !!}</p>
                            <p class="text-sm text-gray-600">Code: {{ $consumableItem?->inventory_code ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $consumable['qty'] ?? 1 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Spare Parts -->
    @if(count($spares) > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Spare Parts</h2>
            <div class="space-y-3">
                @foreach($spares as $spare)
                    @php
                        $spareItem = \App\Models\ExtraItem::find($spare['item_id'] ?? null);
                    @endphp
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $spareItem?->name ?? 'Spare Part' !!}</p>
                            <p class="text-sm text-gray-600">Code: {{ $spareItem?->inventory_code ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $spare['qty'] ?? 1 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Submitted Forms -->
    @if($forms->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Submitted Forms</h2>
            <div class="space-y-3">
                @foreach($forms as $formSubmission)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $formSubmission->form?->name ?? 'Form' !!}</p>
                            @if($formSubmission->form?->description)
                                <p class="text-sm text-gray-600">{!! $formSubmission->form->description !!}</p>
                            @endif
                        </div>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                            style="background-color: #dcfce7; color: #166534;"
                        >
                            ✓ Submitted
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Assigned Technicians -->
    @if($workOrder?->manpowerDetails->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Assigned Technicians</h2>
            <div class="space-y-3">
                @foreach($workOrder->manpowerDetails as $technician)
                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Technician</p>
                                <p class="font-semibold text-gray-900">{{ $technician->user?->display_name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Start Time</p>
                                <p class="font-semibold text-gray-900">{{ $technician->start_time?->format('M d, Y H:i') ?? 'Not started' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">End Time</p>
                                <p class="font-semibold text-gray-900">{{ $technician->end_time?->format('M d, Y H:i') ?? 'Not ended' }}</p>
                            </div>
                        </div>
                        @if($technician->notes)
                            <div class="mt-3 border-t border-gray-200 pt-3">
                                <p class="text-sm font-medium text-gray-600">Notes</p>
                                <p class="mt-1 text-gray-900">{!! $technician->notes !!}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Empty State -->
    @if($forms->count() === 0 && !$workOrder?->description && !$workOrder?->instruction && !$workOrder?->safety_measures && count($tools) === 0 && count($consumables) === 0 && count($spares) === 0)
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
            <p class="text-gray-600">No additional details configured for this work order.</p>
        </div>
    @endif
</div>
