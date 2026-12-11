<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Status | Incident Monitoring</title>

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

        .container { max-width: 1050px; margin: auto; }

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
            margin-bottom: 22px;
        }

        h1 { margin: 0; color: #243b5a; }
        .subtitle { color: #68768a; margin-bottom: 25px; }

        .report-card {
            border: 1px solid #e4e9ef;
            border-radius: 14px;
            padding: 22px;
            margin-top: 18px;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }

        .report-number {
            color: #718096;
            font-size: 13px;
            font-weight: 600;
        }

        h3 { margin: 6px 0; color: #263f60; }

        .status {
            display: inline-block;
            padding: 7px 12px;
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

        .progress {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin: 28px 0 20px;
            position: relative;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
            color: #9aa5b3;
            font-size: 11px;
            font-weight: 600;
        }

        .dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e1e6ed;
            margin: 0 auto 8px;
            border: 4px solid #e1e6ed;
        }

        .step.done { color: #345b8c; }
        .step.done .dot {
            background: #526d91;
            border-color: #dce6f3;
        }

        .latest {
            background: #f3f6fa;
            border-left: 4px solid #e69b79;
            border-radius: 8px;
            padding: 14px 16px;
            margin-top: 18px;
        }

        .latest strong { color: #344f75; }
        .latest p { margin: 7px 0 0; color: #68768a; }

        .details {
            color: #68768a;
            font-size: 13px;
            margin-top: 12px;
        }

        .view-link {
            display: inline-block;
            margin-top: 16px;
            color: #345b8c;
            font-weight: 700;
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
            .report-card { padding: 16px 12px; }
            .step { font-size: 9px; }
            .dot { width: 19px; height: 19px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('employee.dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="card">
        <h1>🔄 Incident Status Tracking</h1>
        <p class="subtitle">
            Track the response progress and latest updates of incidents
            reported by {{ auth()->user()->barangay?->name ?? 'your Barangay' }}.
        </p>

        @forelse ($incidents as $incident)
            @php
                $stages = ['reported', 'verified', 'responding', 'resolved', 'closed'];
                $currentStage = array_search($incident->status, $stages);
                $currentStage = $currentStage === false ? -1 : $currentStage;

                $latestUpdate = $incident->updates->first();
            @endphp

            <div class="report-card">

                <div class="report-header">
                    <div>
                        <div class="report-number">
                            REPORT #{{ $incident->report_number }}
                        </div>
                        <h3>{{ $incident->title }}</h3>
                        <div class="details">
                            {{ $incident->incident_type }}
                            · Reported {{ $incident->reported_at?->format('M d, Y h:i A') ?? 'Date unavailable' }}
                        </div>
                    </div>

                    <span class="status {{ $incident->status }}">
                        {{ ucfirst($incident->status) }}
                    </span>
                </div>

                <div class="progress">
                    @foreach ($stages as $index => $stage)
                        <div class="step {{ $index <= $currentStage ? 'done' : '' }}">
                            <div class="dot"></div>
                            {{ ucfirst($stage) }}
                        </div>
                    @endforeach
                </div>

                <div class="latest">
                    <strong>Latest Incident Update</strong>

                    @if ($latestUpdate)
                        <p>
                            <strong>
                                {{ ucfirst($latestUpdate->new_status) }}
                            </strong>
                            @if ($latestUpdate->remarks)
                                — {{ $latestUpdate->remarks }}
                            @endif
                        </p>
                        <div class="details">
                            Updated {{ $latestUpdate->created_at->format('M d, Y h:i A') }}
                        </div>
                    @else
                        <p>No additional status updates have been recorded yet.</p>
                    @endif
                </div>

                <a class="view-link"
                   href="{{ route('employee.incidents.show', ['incident' => $incident->id, 'from' => 'status']) }}">
                    View Full Incident Details →
                </a>

            </div>

        @empty
            <div class="empty">
                No incident reports available for status tracking.
            </div>
        @endforelse

        <div class="pagination">
            {{ $incidents->links() }}
        </div>
    </div>
</div>
</body>
</html>