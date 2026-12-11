<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Updates | MDRRMO</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #263449;
            min-height: 100vh;
        }

        .topbar {
            background: #172b4d;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            font-size: 21px;
        }

        .topbar p {
            color: #d6deeb;
            font-size: 13px;
            margin-top: 5px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,.12);
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
        }

        .back-link:hover {
            background: rgba(255,255,255,.22);
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h2 {
            font-size: 25px;
            color: #172b4d;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #718096;
            font-size: 14px;
        }

        .history-card {
            background: white;
            border: 1px solid #e4e9f0;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(23,43,77,.05);
        }

        .history-card h3 {
            font-size: 17px;
            margin-bottom: 18px;
            color: #263449;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f7f8fb;
            color: #52647d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            color: #46556a;
        }

        tbody tr:hover {
            background: #fffaf7;
        }

        .report-number {
            font-weight: bold;
            color: #263f65;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .reported {
            background: #e8f1ff;
            color: #2760a5;
        }

        .verified {
            background: #eee9ff;
            color: #6650a4;
        }

        .responding {
            background: #fff0dc;
            color: #a45c0b;
        }

        .resolved {
            background: #e4f6eb;
            color: #237347;
        }

        .closed {
            background: #e9edf2;
            color: #596579;
        }

        .remarks {
            max-width: 260px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .view-link {
            display: inline-block;
            text-decoration: none;
            background: #eaf0f8;
            color: #24466f;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .view-link:hover {
            background: #dce7f5;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #8491a3;
        }

        .pagination {
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #8995a5;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .topbar {
                align-items: flex-start;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            .history-card {
                padding: 15px;
            }

            .page-heading h2 {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div>
        <h1>MDRRMO | Incident Monitoring</h1>
        <p>Incident Update History</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="back-link">
        ← Back to Dashboard
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h2>Incident Updates</h2>
        <p>Review the recorded status changes and remarks across all incident reports.</p>
    </div>

    <section class="history-card">
        <h3>Centralized Update History</h3>

        @if($updates->count() > 0)
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Report Number</th>
                            <th>Incident</th>
                            <th>Barangay</th>
                            <th>Previous Status</th>
                            <th>New Status</th>
                            <th>Updated By</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($updates as $update)
                            <tr>
                                <td>
                                    {{ $update->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                                </td>

                                <td class="report-number">
                                    {{ $update->incident?->report_number ?? 'Incident unavailable' }}
                                </td>

                                <td>
                                    {{ $update->incident?->title ?? 'Incident unavailable' }}
                                </td>

                                <td>
                                    {{ $update->incident?->barangay?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    @if($update->previous_status)
                                        <span class="status {{ $update->previous_status }}">
                                            {{ ucfirst($update->previous_status) }}
                                        </span>
                                    @else
                                        <span>Initial Report</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="status {{ $update->new_status }}">
                                        {{ ucfirst($update->new_status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $update->updater?->name ?? 'Unknown User' }}
                                </td>

                                <td class="remarks">
                                    {{ $update->remarks ?? 'No remarks provided.' }}
                                </td>

                                <td>
                                    @if($update->incident)
                                        <a
                                            href="{{ route('admin.incidents.show', $update->incident->id) }}"
                                            class="view-link"
                                        >
                                            View Report
                                        </a>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $updates->links() }}
            </div>
        @else
            <div class="empty-state">
                <h3>No Incident Updates Yet</h3>
                <p>Recorded incident updates will appear here.</p>
            </div>
        @endif
    </section>

</main>

<footer class="footer">
    © 2026 MDRRMO | Incident Monitoring System
</footer>

</body>
</html>