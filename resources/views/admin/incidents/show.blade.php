<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Details | MDRRMO</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 18px;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #172b4d, #526d91, #e69b79, #f5c58b);
            min-height: 100vh;
            color: #26354a;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            margin: auto;
        }

        .header {
            color: white;
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .header p {
            margin: 0;
            color: #f5e8df;
        }

        .panel {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 22px;
            box-shadow: 0 12px 35px rgba(15, 30, 55, 0.15);
        }

        .panel h2 {
            margin: 0 0 22px;
            color: #304866;
            font-size: 21px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            padding-bottom: 13px;
            border-bottom: 1px solid #e8eaf0;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-item small {
            display: block;
            color: #778397;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .detail-item strong {
            color: #304866;
            overflow-wrap: anywhere;
        }

        .description {
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #e8edf5;
            color: #304866;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .history-item {
            border-left: 3px solid #d99577;
            padding: 4px 0 18px 18px;
            margin-left: 7px;
        }

        .history-item:last-child {
            padding-bottom: 0;
        }

        .history-item h3 {
            margin: 0 0 7px;
            color: #304866;
            font-size: 16px;
        }

        .history-item p {
            margin: 5px 0;
            color: #66758a;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #40546e;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d6dce6;
            border-radius: 10px;
            font: inherit;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 10px;
            padding: 12px 19px;
            background: #405d7d;
            color: white;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover {
            background: #2e4561;
        }

        .back {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.5);
            margin-bottom: 18px;
        }

        .success {
            background: #e5f5e9;
            color: #28613a;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        .notice {
            background: #edf2f8;
            color: #40546e;
            padding: 14px;
            border-radius: 10px;
            line-height: 1.5;
        }

        .empty {
            color: #778397;
        }

        @media (max-width: 650px) {
            body {
                padding: 20px 12px;
            }

            .panel {
                padding: 20px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <a href="{{ route('admin.incidents.index') }}" class="button back">
            ← Back to Incident Reports
        </a>

        <h1>Incident Details</h1>
        <p>Review the incident report and monitor its response progress.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <section class="panel">
        <h2>Incident Information</h2>

        <div class="details">
            <div class="detail-item">
                <small>Report Number</small>
                <strong>{{ $incident->report_number }}</strong>
            </div>

            <div class="detail-item">
                <small>Current Status</small>
                <span class="status">{{ ucfirst($incident->status) }}</span>
            </div>

            <div class="detail-item">
                <small>Incident Title</small>
                <strong>{{ $incident->title }}</strong>
            </div>

            <div class="detail-item">
                <small>Incident Type</small>
                <strong>{{ $incident->incident_type }}</strong>
            </div>

            <div class="detail-item">
                <small>Barangay</small>
                <strong>{{ $incident->barangay->name ?? 'Not assigned' }}</strong>
            </div>

            <div class="detail-item">
                <small>Reported By</small>
                <strong>{{ $incident->reporter->name ?? 'Unknown' }}</strong>
            </div>

            <div class="detail-item">
                <small>Location</small>
                <strong>{{ $incident->location }}</strong>
            </div>

            <div class="detail-item">
                <small>Severity</small>
                <strong>{{ ucfirst($incident->severity) }}</strong>
            </div>

            <div class="detail-item">
                <small>Date Reported</small>
                <strong>{{ $incident->reported_at?->format('F d, Y h:i A') ?? 'Not available' }}</strong>
            </div>

            <div class="detail-item">
                <small>Date Resolved</small>
                <strong>{{ $incident->resolved_at?->format('F d, Y h:i A') ?? 'Not yet resolved' }}</strong>
            </div>

            <div class="detail-item full">
                <small>Incident Description</small>
                <strong class="description">{{ $incident->description }}</strong>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Update Incident Status</h2>

        @if($incident->status !== 'closed')

            @php
                $nextStatuses = [
                    'reported' => 'verified',
                    'verified' => 'responding',
                    'responding' => 'resolved',
                    'resolved' => 'closed',
                ];

                $nextStatus = $nextStatuses[$incident->status] ?? null;
            @endphp

            @if($nextStatus)
                <p class="notice">
                    Current status: <strong>{{ ucfirst($incident->status) }}</strong><br>
                    Next allowed status: <strong>{{ ucfirst($nextStatus) }}</strong>
                </p>

                <form action="{{ route('admin.incidents.status', $incident) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="status">New Status</label>

                        <select name="status" id="status" required>
                            <option value="{{ $nextStatus }}">
                                {{ ucfirst($nextStatus) }}
                            </option>
                        </select>

                        @error('status')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="remarks">Admin Remarks</label>

                        <textarea
                            name="remarks"
                            id="remarks"
                            placeholder="Enter details about this status update..."
                            required
                        >{{ old('remarks') }}</textarea>

                        @error('remarks')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="button">
                        Save Status Update
                    </button>
                </form>
            @endif

        @else
            <p class="notice">
                This incident has been officially closed. No further status updates are allowed.
            </p>
        @endif
    </section>

    <section class="panel">
        <h2>Incident Status History</h2>

        @forelse($incident->updates->sortBy('created_at') as $update)
            <div class="history-item">
                <h3>
                    @if($update->previous_status)
                        {{ ucfirst($update->previous_status) }}
                        → {{ ucfirst($update->new_status) }}
                    @else
                        Initial Report: {{ ucfirst($update->new_status) }}
                    @endif
                </h3>

                <p>
                    <strong>Updated by:</strong>
                    {{ $update->updater->name ?? 'Unknown user' }}
                </p>

                <p>
                    <strong>Date:</strong>
                    {{ $update->created_at->format('F d, Y h:i A') }}
                </p>

                <p>
                    <strong>Remarks:</strong>
                    {{ $update->remarks ?? 'No remarks provided.' }}
                </p>
            </div>
        @empty
            <p class="empty">No status history is available for this incident.</p>
        @endforelse
    </section>

</div>
</body>
</html>