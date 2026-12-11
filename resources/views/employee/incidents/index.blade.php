<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Incident Reports | Incident Monitoring</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px 20px;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #172b4d, #526d91, #e69b79, #f5c58b);
            color: #26344a;
        }

        .container { max-width: 1150px; margin: auto; }

        .back {
            display: inline-block;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .card {
            background: rgba(255,255,255,.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,.18);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 { margin: 0; color: #243b5a; }
        .subtitle { color: #68768a; }

        .add-button {
            background: #344f75;
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .success {
            padding: 13px;
            background: #e5f7ec;
            color: #17663a;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e4e9ef;
            text-align: left;
        }

        th {
            background: #edf1f7;
            color: #344f75;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .reported { background: #e5edf8; color: #345b8c; }
        .verified { background: #e8e5ff; color: #5140a0; }
        .responding { background: #fff0d9; color: #946000; }
        .resolved { background: #e0f5e9; color: #17663a; }
        .closed { background: #e8eaed; color: #4b5563; }

        .view-link {
            color: #345b8c;
            font-weight: 600;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #68768a;
        }

        .pagination { margin-top: 22px; }

        @media (max-width: 600px) {
            .card { padding: 20px 14px; }
            .header { align-items: stretch; }
            .add-button { text-align: center; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('employee.dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="card">

        <div class="header">
            <div>
                <h1>📋 My Incident Reports</h1>
                <p class="subtitle">
                    Monitor incident reports from
                    {{ auth()->user()->barangay?->name ?? 'your Barangay' }}.
                </p>
            </div>

            <a href="{{ route('employee.incidents.create') }}" class="add-button">
                + Report an Incident
            </a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Report Number</th>
                        <th>Incident Title</th>
                        <th>Type</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th>Date Reported</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($incidents as $incident)
                        <tr>
                            <td>{{ $incident->report_number }}</td>
                            <td>{{ $incident->title }}</td>
                            <td>{{ $incident->incident_type }}</td>
                            <td>{{ ucfirst($incident->severity) }}</td>
                            <td>
                                <span class="status {{ $incident->status }}">
                                    {{ $incident->status }}
                                </span>
                            </td>
                            <td>{{ $incident->reported_at?->format('M d, Y h:i A') }}</td>
                            <td>
                                <a class="view-link"
                                   href="{{ route('employee.incidents.show', $incident) }}">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                No incident reports yet. Submit your first incident report.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $incidents->links() }}
        </div>

    </div>
</div>
</body>
</html>