<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Details | Incident Monitoring</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px 18px;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #172b4d, #526d91, #e69b79, #f5c58b);
            color: #26344a;
        }

        .container { max-width: 900px; margin: auto; }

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
            margin-bottom: 20px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0,0,0,.15);
        }

        h1, h2 { color: #243b5a; }
        h1 { margin-top: 0; }
        h2 { font-size: 19px; }

        .report-number { color: #68768a; }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail {
            padding: 13px;
            background: #f3f6fa;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .detail strong {
            display: block;
            color: #526d91;
            font-size: 12px;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .description {
            white-space: pre-line;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .reported { background: #e5edf8; color: #345b8c; }
        .verified { background: #e8e5ff; color: #5140a0; }
        .responding { background: #fff0d9; color: #946000; }
        .resolved { background: #e0f5e9; color: #17663a; }
        .closed { background: #e8eaed; color: #4b5563; }

        .history-item {
            border-left: 3px solid #e69b79;
            padding: 5px 0 18px 18px;
            margin-left: 8px;
        }

        .history-item:last-child { padding-bottom: 0; }

        .history-item strong { color: #344f75; }

        .remarks {
            color: #526174;
            margin-top: 8px;
            white-space: pre-line;
        }

        .muted { color: #718096; font-size: 13px; }

        @media (max-width: 600px) {
            .card { padding: 22px 17px; }
            .details { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
<div class="container">

    @if (request('from') === 'status')
    <a href="{{ route('employee.incidents.status') }}" class="back">
        ← Back to Incident Status
    </a>
@else
    <a href="{{ route('employee.incidents.index') }}" class="back">
        ← Back to My Incident Reports
    </a>
@endif

    <div class="card">
        <h1>🚨 Incident Details</h1>

        <p class="report-number">
            Report Number: <strong>{{ $incident->report_number }}</strong>
        </p>

        <p>
            Current Status:
            <span class="status {{ $incident->status }}">
                {{ $incident->status }}
            </span>
        </p>

        <div class="details">
            <div class="detail">
                <strong>Incident Title</strong>
                {{ $incident->title }}
            </div>

            <div class="detail">
                <strong>Incident Type</strong>
                {{ $incident->incident_type }}
            </div>

            <div class="detail">
                <strong>Severity</strong>
                {{ ucfirst($incident->severity) }}
            </div>

            <div class="detail">
                <strong>Barangay</strong>
                {{ $incident->barangay->name }}
            </div>

            <div class="detail">
                <strong>Location</strong>
                {{ $incident->location }}
            </div>

            <div class="detail">
                <strong>Date Reported</strong>
                {{ $incident->reported_at?->format('F d, Y h:i A') }}
            </div>
        </div>

        <h2>Incident Description</h2>
        <p class="description">{{ $incident->description }}</p>

        @if ($incident->resolved_at)
            <p>
                <strong>Resolved At:</strong>
                {{ $incident->resolved_at->format('F d, Y h:i A') }}
            </p>
        @endif
    </div>


{{-- EDIT AND DELETE INCIDENT BUTTONS --}}
@if ($incident->status === 'reported')

    <div style="display: flex; gap: 12px; flex-wrap: wrap; margin: 25px 0;">

        <a href="{{ route('employee.incidents.edit', $incident) }}"
           style="background: #315b43; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none;">
            ✏️ Edit Report
        </a>

        <form action="{{ route('employee.incidents.destroy', $incident) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this incident report?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    style="background: #b83232; color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer;">
                🗑️ Delete Report
            </button>

        </form>

    </div>

@endif

    <div class="card">
        <h2>🔄 Incident Status History</h2>

        <p class="muted">
            Follow the updates recorded by the Barangay and MDRRMO.
        </p>

        @forelse ($incident->updates->sortBy('created_at') as $update)
            <div class="history-item">
                <strong>
                    {{ $update->previous_status
                        ? ucfirst($update->previous_status) . ' → '
                        : '' }}
                    {{ ucfirst($update->new_status) }}
                </strong>

                <p class="muted">
                    {{ $update->created_at->format('F d, Y h:i A') }}
                    · Updated by: {{ $update->updater->name }}
                </p>

                @if ($update->remarks)
                    <div class="remarks">
                        {{ $update->remarks }}
                    </div>
                @endif
            </div>
        @empty
            <p class="muted">No status history is available.</p>
        @endforelse
    </div>

</div>
</body>
</html>