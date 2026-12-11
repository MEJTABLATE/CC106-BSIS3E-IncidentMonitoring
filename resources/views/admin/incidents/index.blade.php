<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Reports | MDRRMO</title>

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

        .container { max-width: 1250px; margin: auto; }

        .back {
            display: inline-block;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .card {
            background: rgba(255,255,255,.96);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,.18);
        }

        h1 { margin: 0; color: #243b5a; }

        .subtitle {
            color: #68768a;
            margin-bottom: 25px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e4e9ef;
        }

        th {
            background: #edf1f7;
            color: #344f75;
        }

        tr:hover td { background: #f8f9fc; }

        .status, .severity {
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

        .low { background: #e0f5e9; color: #17663a; }
        .medium { background: #e5edf8; color: #345b8c; }
        .high { background: #fff0d9; color: #946000; }
        .critical { background: #fde2e2; color: #a12626; }

        .view-link {
            color: #345b8c;
            text-decoration: none;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #68768a;
        }

        .pagination { margin-top: 22px; }

        @media (max-width: 600px) {
            .card { padding: 22px 14px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        ← Back to MDRRMO Dashboard
    </a>

    <div class="card">

        <h1>🚨 Incident Reports</h1>

        <p class="subtitle">
            Monitor and review incident reports submitted by all Barangays.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Report Number</th>
                        <th>Incident Title</th>
                        <th>Barangay</th>
                        <th>Reported By</th>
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
                            <td>{{ $incident->barangay->name }}</td>
                            <td>{{ $incident->reporter->name }}</td>
                            <td>{{ $incident->incident_type }}</td>
                            <td>
                                <span class="severity {{ $incident->severity }}">
                                    {{ $incident->severity }}
                                </span>
                            </td>
                            <td>
                                <span class="status {{ $incident->status }}">
                                    {{ $incident->status }}
                                </span>
                            </td>
                            <td>
                                {{ $incident->reported_at?->format('M d, Y h:i A') }}
                            </td>
                            <td>
                                <a class="view-link"
                                   href="{{ route('admin.incidents.show', $incident) }}">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                No incident reports have been submitted yet.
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