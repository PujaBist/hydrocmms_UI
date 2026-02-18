@php
    $template = $workOrder?->template;
    $tools = $template?->templateItems()
        ->where('item_type', 'App\\Models\\Tackle')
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
@endphp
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
                <p>{{ $template?->title ?? 'Preventive Work Order' }}</p>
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
                @if($workOrder->assignedBy?->display_name)
                <tr>
                    <td>Assigned By:</td>
                    <td>{{ $workOrder->assignedBy->display_name }}</td>
                </tr>
                @endif
                @if($workOrder->assignedTo?->display_name)
                <tr>
                    <td>Assigned To:</td>
                    <td>{{ $workOrder->assignedTo->display_name }}</td>
                </tr>
                @endif
                <tr>
                    <td>WO Type:</td>
                    <td>PM (Preventive)</td>
                </tr>
                @if($template?->priority)
                <tr>
                    <td>Priority:</td>
                    <td>{{ $template->priority }}</td>
                </tr>
                @endif
                @if($template?->crew_size)
                <tr>
                    <td>Crew Size:</td>
                    <td>{{ $template->crew_size }}</td>
                </tr>
                @endif
                @if($template?->estimated_man_hour)
                <tr>
                    <td>Est. Manpower Hour:</td>
                    <td>{{ $template->estimated_man_hour }}</td>
                </tr>
                @endif
            </table>
        </div>
        <div class="flex-col-50">
            <div class="section-title">Scheduling Information</div>
            <table class="details-table">
                @if($workOrder->created_at)
                <tr>
                    <td>Request Date:</td>
                    <td>{{ $workOrder->created_at->format('Y/m/d') }}</td>
                </tr>
                <tr>
                    <td>Request Time:</td>
                    <td>{{ $workOrder->created_at->format('H:i') }}</td>
                </tr>
                @endif
                @if($workOrder->schedule_start_date)
                <tr>
                    <td>Scheduled Start Date:</td>
                    <td>{{ $workOrder->schedule_start_date->format('Y/m/d') }}</td>
                </tr>
                @endif
                @if($workOrder->schedule_finish_date)
                <tr>
                    <td>Scheduled Finish Date:</td>
                    <td>{{ $workOrder->schedule_finish_date->format('Y/m/d') }}</td>
                </tr>
                @endif
                @if($workOrder->close_date)
                <tr>
                    <td>Completion Date:</td>
                    <td>{{ $workOrder->close_date->format('Y/m/d') }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- List of Tools -->
    @if($tools->count() > 0)
        <div class="section-title">List of Tools</div>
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
                @foreach($tools as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item?->inventory_code ?? '-' }}</td>
                        <td>{{ $item->item?->model_no ?? '-' }}</td>
                        <td>{{ $item->item?->name ?? '-' }}</td>
                        <td>{{ $item->qty ?? 1 }}</td>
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
        <div class="section-title">List of Tools</div>
        <p class="empty-message">No tools required for this work order</p>
    @endif

    <!-- Template Details -->
    @if($template)
        <!-- Template Description -->
        @if($template->description)
            <div class="section-title">Template Description</div>
            <div style="font-size: 11px; color: #333; margin: 5px 0;">
                {!! strip_tags($template->description) !!}
            </div>
        @endif

        <!-- Template Instructions -->
        @if($template->instructions)
            <div class="section-title">Instructions</div>
            <div style="font-size: 11px; color: #333; margin: 5px 0;">
                {!! strip_tags($template->instructions) !!}
            </div>
        @endif

        <!-- Template Safety Measures -->
        @if($template->safety_measures)
            <div class="section-title">Safety Measures</div>
            <div style="font-size: 11px; color: #333; margin: 5px 0;">
                {!! strip_tags($template->safety_measures) !!}
            </div>
        @endif

        <!-- Template Comments -->
        @if($template->comments)
            <div class="section-title">Comments</div>
            <div style="font-size: 11px; color: #333; margin: 5px 0;">
                {!! strip_tags($template->comments) !!}
            </div>
        @endif
    @endif

    <!-- List of Consumables -->
    @if($consumables->count() > 0)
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
                @foreach($consumables as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item?->inventory_code ?? '-' }}</td>
                        <td>{{ $item->item?->name ?? '-' }}</td>
                        <td>{{ $item->qty ?? 1 }}</td>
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
    @if($spares->count() > 0)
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
                @foreach($spares as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item?->inventory_code ?? '-' }}</td>
                        <td>{{ $item->item?->name ?? '-' }}</td>
                        <td>{{ $item->qty ?? 1 }}</td>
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
