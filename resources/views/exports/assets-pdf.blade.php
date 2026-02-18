<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Assets List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            padding: 10px 30px;
        }
        .header {
            display: table;
            width: 100%;
            border-bottom: 2px solid #000;
            padding: 15px 0;
            margin-bottom: 15px;
            page-break-after: avoid;
        }
        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: auto;
            padding-right: 20px;
        }
        .header-left img {
            height: 70px;
            width: auto;
            display: inline-block;
            vertical-align: middle;
            margin-right: 15px;
        }
        .header-info {
            display: inline-block;
            vertical-align: middle;
        }
        .header-info h1 {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin: 0;
            line-height: 1.2;
        }
        .header-info p {
            font-size: 14px;
            color: #666;
            margin: 3px 0 0 0;
            line-height: 1;
        }
        .header-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
            font-size: 12px;
            color: #666;
            width: auto;
        }
        .header-right p {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table thead {
            background-color: #f3f4f6;
            border-bottom: 2px solid #d1d5db;
        }
        table th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            color: #1f2937;
            font-size: 12px;
        }
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }
        table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .condition-badge {
            display: inline-block;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
        }
        .condition-active {
            background-color: #dcfce7;
            color: #166534;
        }
        .condition-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .condition-scrap {
            background-color: #f3e8ff;
            color: #6b21a8;
        }
        .footer {
            border-top: 1px solid #e5e7eb;
            margin-top: 15px;
            padding-top: 8px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <img src="{{ public_path('images/applogobg.png') }}" alt="HydroCMMS Logo">
            <div class="header-info">
                <h1>HydroCMMS</h1>
                <p>Assets Information</p>
            </div>
        </div>
        <div class="header-right">
            <p>Generated {{ now()->format('m/d/Y, g:i:s A') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ASSET NAME</th>
                <th>TYPE</th>
                <th>LOCATION</th>
                <th>CONDITION</th>
                <th>DESCRIPTION</th>
                <th>CREATED</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $asset)
                <tr>
                    <td>{{ $asset->id }}</td>
                    <td>{{ $asset->asset_name }}</td>
                    <td>{{ $asset->assetType?->type_name ?? '-' }}</td>
                    <td>{{ $asset->formatted_location }}</td>
                    <td>
                        @if($asset->asset_condition === 'active')
                            <span class="condition-badge condition-active">{{ ucfirst($asset->asset_condition) }}</span>
                        @elseif($asset->asset_condition === 'inactive')
                            <span class="condition-badge condition-inactive">{{ ucfirst($asset->asset_condition) }}</span>
                        @elseif($asset->asset_condition === 'scrap')
                            <span class="condition-badge condition-scrap">{{ ucfirst($asset->asset_condition) }}</span>
                        @else
                            <span class="condition-badge">{{ ucfirst($asset->asset_condition ?? '-') }}</span>
                        @endif
                    </td>
                    <td>{{ substr(strip_tags($asset->description ?? ''), 0, 50) ?? '-' }}</td>
                    <td>{{ $asset->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No assets found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Assets: {{ count($data) }} | This is an automated report from the CMMS System</p>
    </div>
</body>
</html>
