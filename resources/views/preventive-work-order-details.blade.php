@php
    $workOrder = $workOrder ?? null;
    $template = $workOrder?->template;
    
    // Get all template items
    $forms = $template?->templateItems()
        ->where('item_type', 'App\\Models\\Form')
        ->with('item')
        ->get() ?? collect();
    
    $consumables = $template?->templateItems()
        ->where('item_type', 'App\\Models\\Consumable')
        ->with('item')
        ->get() ?? collect();
    
    $spares = $template?->templateItems()
        ->where('item_type', 'App\\Models\\ExtraItem')
        ->with('item')
        ->get() ?? collect();
    
    $tools = $template?->templateItems()
        ->where('item_type', 'App\\Models\\Tackle')
        ->with('item')
        ->get() ?? collect();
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
                                'assigned' => '#fef3c7',
                                'closed' => '#dcfce7',
                                'verified' => '#dcfce7',
                                'rejected' => '#fee2e2',
                                default => '#f3f4f6',
                            } }};
                            color: {{ match($workOrder?->status) {
                                'open' => '#0c4a6e',
                                'assigned' => '#92400e',
                                'closed' => '#166534',
                                'verified' => '#166534',
                                'rejected' => '#991b1b',
                                default => '#374151',
                            } }};
                        "
                    >
                        {{ ucfirst($workOrder?->status ?? 'N/A') }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Template</p>
                <p class="text-lg font-semibold text-gray-900">{{ $template?->title ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Priority</p>
                <p class="text-lg font-semibold">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                        style="
                            background-color: {{ match($template?->priority) {
                                'immediate' => '#fee2e2',
                                'high' => '#fef3c7',
                                'normal' => '#dbeafe',
                                default => '#f3f4f6',
                            } }};
                            color: {{ match($template?->priority) {
                                'immediate' => '#991b1b',
                                'high' => '#92400e',
                                'normal' => '#0c4a6e',
                                default => '#374151',
                            } }};
                        "
                    >
                        {{ ucfirst($template?->priority ?? 'Normal') }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Location</p>
                <p class="text-lg font-semibold text-gray-900">{{ $template?->location?->location_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Asset</p>
                <p class="text-lg font-semibold text-gray-900">{{ $template?->asset?->asset_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Scheduled Start</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $workOrder?->schedule_start_date?->format('M d, Y H:i') ?? 'Not set' }}
                </p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Scheduled By</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->scheduledBy?->display_name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Assigned To</p>
                <p class="text-lg font-semibold text-gray-900">{{ $workOrder?->assignedTo?->display_name ?? 'Not assigned' }}</p>
            </div>
        </div>
    </div>

    <!-- Template Details -->
    @if($template)
        <!-- Template Description -->
        @if($template->description)
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="mb-4 text-xl font-bold text-gray-900">Template Description</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! $template->description !!}
                </div>
            </div>
        @endif

        <!-- Template Instructions -->
        @if($template->instructions)
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="mb-4 text-xl font-bold text-gray-900">Instructions</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! $template->instructions !!}
                </div>
            </div>
        @endif

        <!-- Template Safety Measures -->
        @if($template->safety_measures)
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="mb-4 text-xl font-bold text-gray-900">Safety Measures</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! $template->safety_measures !!}
                </div>
            </div>
        @endif

        <!-- Template Comments -->
        @if($template->comments)
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="mb-4 text-xl font-bold text-gray-900">Comments</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! $template->comments !!}
                </div>
            </div>
        @endif
    @endif

    <!-- Required Forms -->
    @if($forms->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Required Forms</h2>
            <div class="space-y-3">
                @foreach($forms as $item)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $item->item?->name ?? 'Form' !!}</p>
                            @if($item->item?->description)
                                <p class="text-sm text-gray-600">{!! $item->item->description !!}</p>
                            @endif
                        </div>
                        @php
                            $submission = $workOrder?->workOrderForms()
                                ->where('form_id', $item->item_id)
                                ->first();
                        @endphp
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                            style="
                                background-color: {{ $submission ? '#dcfce7' : '#fef3c7' }};
                                color: {{ $submission ? '#166534' : '#92400e' }};
                            "
                        >
                            {{ $submission ? '✓ Submitted' : '⏳ Pending' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Consumables -->
    @if($consumables->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Consumables</h2>
            <div class="space-y-3">
                @foreach($consumables as $item)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $item->item?->name ?? 'Consumable' !!}</p>
                            @if($item->notes)
                                <p class="text-sm text-gray-600">{!! $item->notes !!}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $item->qty ?? 1 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Spares / Extra Items -->
    @if($spares->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Spares</h2>
            <div class="space-y-3">
                @foreach($spares as $item)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $item->item?->name ?? 'Spare Part' !!}</p>
                            @if($item->notes)
                                <p class="text-sm text-gray-600">{!! $item->notes !!}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $item->qty ?? 1 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Tools & Equipment -->
    @if($tools->count() > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Tools & Equipment</h2>
            <div class="space-y-3">
                @foreach($tools as $item)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{!! $item->item?->name ?? 'Tool/Equipment' !!}</p>
                            @if($item->notes)
                                <p class="text-sm text-gray-600">{!! $item->notes !!}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $item->qty ?? 1 }}</p>
                        </div>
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
    @if($forms->count() === 0 && $consumables->count() === 0 && $spares->count() === 0 && $tools->count() === 0)
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
            <p class="text-gray-600">No template items configured for this work order.</p>
        </div>
    @endif
</div>
