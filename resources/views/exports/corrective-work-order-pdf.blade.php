<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Work Order #{{ $workOrder->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.4;
            padding: 25px 35px;
        }
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #1f2937;
            padding: 15px 0 20px 0;
            margin-bottom: 20px;
            page-break-after: avoid;
        }
        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: auto;
        }
        .header-left img {
            height: 65px;
            width: auto;
            margin-right: 20px;
        }
        .header-info {
            display: inline-block;
            vertical-align: middle;
        }
        .header-info h1 {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .header-info p {
            font-size: 12px;
            color: #555;
            margin: 3px 0 0 0;
        }
        .header-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
            font-size: 11px;
        }
        .header-right p {
            margin: 2px 0;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1f2937;
            margin-top: 18px;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #d1d5db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.details-table td {
            padding: 7px 12px;
            font-size: 11px;
            border-bottom: 1px solid #e5e7eb;
        }
        table.details-table td:first-child {
            font-weight: 600;
            width: 35%;
            color: #374151;
        }
        table.list-table {
            margin-top: 8px;
            border: 1px solid #d1d5db;
        }
        table.list-table thead {
            background-color: #f3f4f6;
            border-bottom: 2px solid #d1d5db;
        }
        table.list-table th {
            padding: 9px 12px;
            text-align: left;
            font-weight: 600;
            color: #1f2937;
            font-size: 11px;
            border-right: 1px solid #d1d5db;
        }
        table.list-table th:last-child {
            border-right: none;
        }
        table.list-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            font-size: 10px;
        }
        table.list-table td:last-child {
            border-right: none;
        }
        table.list-table tbody tr:last-child td {
            border-bottom: 1px solid #d1d5db;
        }
        table.list-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        .footer {
            border-top: 2px solid #d1d5db;
            margin-top: 25px;
            padding-top: 12px;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
        .empty-message {
            color: #999;
            font-style: italic;
            font-size: 11px;
            padding: 8px 0;
        }
        .rich-text {
            font-size: 11px;
            color: #333;
            margin: 8px 0;
            line-height: 1.5;
        }
        .flex-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .flex-col-50 {
            display: table-cell;
            width: 50%;
            padding-right: 25px;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <img src="{{ public_path('images/applogobg.png') }}" alt="HydroCMMS Logo">
            <div class="header-info">
                <h1>HYDRO CMMS</h1>
                <p>{{ $workOrder->title ?? 'Corrective Work Order' }}</p>
            </div>
        </div>
        <div class="header-right">
            <p><strong>Work Order no: {{ str_pad($workOrder->id, 6, '0', STR_PAD_LEFT) }}</strong></p>
            <p>{{ now()->format('Y/m/d') }}</p>
        </div>
    </div>

    <!-- Work Order Details -->
    <div class="flex-row">
        <div class="flex-col-50">
            <div class="section-title">Work Order Information</div>
            <table class="details-table">
                @if($workOrder->status)
                <tr>
                    <td>Status:</td>
                    <td>{{ ucfirst($workOrder->status) }}</td>
                </tr>
                @endif
                @if($workOrder->priority)
                <tr>
                    <td>Priority:</td>
                    <td>{{ ucfirst($workOrder->priority) }}</td>
                </tr>
                @endif
                @if($workOrder->observedBy?->display_name)
                <tr>
                    <td>Observed By:</td>
                    <td>{{ $workOrder->observedBy->display_name }}</td>
                </tr>
                @endif
                @if($workOrder->assignedTo?->display_name)
                <tr>
                    <td>Assigned To:</td>
                    <td>{{ $workOrder->assignedTo->display_name }}</td>
                </tr>
                @endif
                @if($workOrder->fault_date)
                <tr>
                    <td>Fault Date:</td>
                    <td>{{ $workOrder->fault_date->format('Y/m/d H:i') }}</td>
                </tr>
                @endif
            </table>
        </div>
        <div class="flex-col-50">
            <div class="section-title">Location & Asset Information</div>
            <table class="details-table">
                @if($workOrder->location?->location_name)
                <tr>
                    <td>Location:</td>
                    <td>{{ $workOrder->location->location_name }}</td>
                </tr>
                @endif
                @if($workOrder->subLocation?->location_name)
                <tr>
                    <td>Sub Location:</td>
                    <td>{{ $workOrder->subLocation->location_name }}</td>
                </tr>
                @endif
                @if($workOrder->asset?->asset_name)
                <tr>
                    <td>Asset:</td>
                    <td>{{ $workOrder->asset->asset_name }}</td>
                </tr>
                @endif
                @if($workOrder->created_at)
                <tr>
                    <td>Created Date:</td>
                    <td>{{ $workOrder->created_at->format('Y/m/d H:i') }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- Fault Description -->
    @if($workOrder->description)
        <div class="section-title">Fault Description</div>
        <div class="rich-text">
            {!! strip_tags($workOrder->description) !!}
        </div>
    @endif

    <!-- Instructions -->
    @if($workOrder->instruction)
        <div class="section-title">Instructions</div>
        <div class="rich-text">
            {!! strip_tags($workOrder->instruction) !!}
        </div>
    @endif

    <!-- Safety Measures -->
    @if($workOrder->safety_measures)
        <div class="section-title">Safety Measures</div>
        <div class="rich-text">
            {!! strip_tags($workOrder->safety_measures) !!}
        </div>
    @endif

    <!-- List of Tools -->
    @php
        $tools = $workOrder->resources['tools'] ?? [];
    @endphp
    @if(count($tools) > 0)
        <div class="section-title">List of Tools / Equipment</div>
        <table class="list-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item No</th>
                    <th>Equipment No</th>
                    <th>Description</th>
                    <th>Qty Required</th>
                    <th>Date Used</th>
                    <th>Qty Used</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tools as $index => $tool)
                    @php
                        $tackle = \App\Models\Tackle::find($tool['tool_id'] ?? $tool['id'] ?? null);
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tackle?->inventory_code ?? '-' }}</td>
                        <td>{{ $tackle?->model_no ?? '-' }}</td>
                        <td>{{ $tackle?->name ?? '-' }}</td>
                        <td>{{ $tool['qty'] ?? 1 }}</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: 600;">Total</td>
                    <td colspan="3">-</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="section-title">List of Tools / Equipment</div>
        <p class="empty-message">No tools required for this work order</p>
    @endif

    <!-- List of Consumables -->
    @php
        $consumables = $workOrder->resources['consumables'] ?? [];
    @endphp
    @if(count($consumables) > 0)
        <div class="section-title">List of Consumables</div>
        <table class="list-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item No</th>
                    <th>Description</th>
                    <th>Qty Required</th>
                    <th>Qty Used</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consumables as $index => $consumable)
                    @php
                        $consumableItem = \App\Models\Consumable::find($consumable['consumable_id'] ?? null);
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $consumableItem?->inventory_code ?? '-' }}</td>
                        <td>{{ $consumableItem?->name ?? '-' }}</td>
                        <td>{{ $consumable['qty'] ?? 1 }}</td>
                        <td>-</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: 600;">Total</td>
                    <td colspan="2">-</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="section-title">List of Consumables</div>
        <p class="empty-message">No consumables required for this work order</p>
    @endif

    <!-- List of Spare Parts -->
    @php
        $spares = $workOrder->resources['spares'] ?? [];
    @endphp
    @if(count($spares) > 0)
        <div class="section-title">List of Spare Parts</div>
        <table class="list-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item No</th>
                    <th>Description</th>
                    <th>Qty Required</th>
                    <th>Qty Used</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spares as $index => $spare)
                    @php
                        $spareItem = \App\Models\ExtraItem::find($spare['item_id'] ?? null);
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $spareItem?->inventory_code ?? '-' }}</td>
                        <td>{{ $spareItem?->name ?? '-' }}</td>
                        <td>{{ $spare['qty'] ?? 1 }}</td>
                        <td>-</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: 600;">Total</td>
                    <td colspan="2">-</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="section-title">List of Spare Parts</div>
        <p class="empty-message">No spare parts required for this work order</p>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>This is an automated report from the CMMS System | Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
