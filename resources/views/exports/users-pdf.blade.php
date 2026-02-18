<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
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
        .role-badge {
            display: inline-block;
            background-color: #dbeafe;
            color: #1e40af;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            margin-right: 3px;
            margin-bottom: 2px;
        }
        .verified-badge {
            display: inline-block;
            background-color: #fef3c7;
            color: #92400e;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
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
                <p>User Information</p>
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
                <th>DISPLAY NAME</th>
                <th>USERNAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>DEPARTMENT</th>
                <th>ROLE</th>
                <th>EMAIL VERIFIED</th>
                <th>CREATED</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->display_name }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->department?->name ?? '-' }}</td>
                    <td>
                        @forelse($user->roles as $role)
                            <span class="role-badge">{{ $role->name }}</span>
                        @empty
                            -
                        @endforelse
                    </td>
                    <td>
                        <span class="verified-badge">No</span>
                    </td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #999;">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Users: {{ count($users) }} | This is an automated report from the CMMS System</p>
    </div>
</body>
</html>
