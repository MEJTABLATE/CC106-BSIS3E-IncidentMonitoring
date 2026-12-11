<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Overview | MDRRMO</title>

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
            max-width: 1200px;
            margin: 35px auto;
        }

        .page-heading {
            margin-bottom: 25px;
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

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #e4e9f0;
            box-shadow: 0 5px 20px rgba(23,43,77,.05);
            border-top: 4px solid #526d91;
        }

        .summary-card:nth-child(2) {
            border-top-color: #e69b79;
        }

        .summary-card:nth-child(3) {
            border-top-color: #8b7bb8;
        }

        .summary-card:nth-child(4) {
            border-top-color: #55a58a;
        }

        .summary-card p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .summary-card h3 {
            font-size: 30px;
            color: #172b4d;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e4e9f0;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(23,43,77,.05);
        }

        .panel h3 {
            color: #263449;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .metric-row {
            margin-bottom: 19px;
        }

        .metric-label {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin-bottom: 8px;
            color: #526176;
        }

        .metric-value {
            font-weight: bold;
            color: #263449;
        }

        .bar-track {
            height: 9px;
            background: #edf0f5;
            border-radius: 20px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 20px;
            background: #526d91;
        }

        .status-reported { background: #6194d0; }
        .status-verified { background: #8b7bb8; }
        .status-responding { background: #e69b45; }
        .status-resolved { background: #55a58a; }
        .status-closed { background: #8491a3; }

        .severity-low { background: #55a58a; }
        .severity-medium { background: #e6b75f; }
        .severity-high { background: #e69b79; }
        .severity-critical { background: #d75b63; }

        .barangay-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .barangay-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            background: #f7f8fb;
            border-radius: 9px;
        }

        .barangay-item span:first-child {
            color: #526176;
            font-size: 13px;
        }

        .barangay-count {
            color: #24466f;
            background: #e7eef8;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty-state {
            text-align: center;
            padding: 25px 10px;
            color: #8491a3;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #8995a5;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .container {
                width: 94%;
                margin: 22px auto;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .summary-card {
                padding: 17px;
            }

            .summary-card h3 {
                font-size: 25px;
            }

            .panel {
                padding: 17px;
            }

            .page-heading h2 {
                font-size: 21px;
            }
        }

        @media (max-width: 380px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div>
        <h1>MDRRMO | Incident Monitoring</h1>
        <p>Monitoring Overview</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="back-link">
        ← Back to Dashboard
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h2>Monitoring Overview</h2>
        <p>View incident statistics, current response statuses, severity levels, and Barangay reports.</p>
    </div>

    <section class="summary-grid">

        <div class="summary-card">
            <p>Total Active Incidents</p>
            <h3>{{ $totalIncidents }}</h3>
        </div>

        <div class="summary-card">
            <p>Reported</p>
            <h3>{{ $statusCounts->get('reported', 0) }}</h3>
        </div>

        <div class="summary-card">
            <p>Responding</p>
            <h3>{{ $statusCounts->get('responding', 0) }}</h3>
        </div>

        <div class="summary-card">
            <p>Resolved</p>
            <h3>{{ $statusCounts->get('resolved', 0) }}</h3>
        </div>

    </section>

    <section class="content-grid">

        <div class="panel">
            <h3>Incidents by Status</h3>

            @if($totalIncidents > 0)
                @foreach(['reported', 'verified', 'responding', 'resolved', 'closed'] as $status)
                    @php
                        $count = $statusCounts->get($status, 0);
                        $percentage = ($count / $totalIncidents) * 100;
                    @endphp

                    <div class="metric-row">
                        <div class="metric-label">
                            <span>{{ ucfirst($status) }}</span>
                            <span class="metric-value">{{ $count }}</span>
                        </div>

                        <div class="bar-track">
                            <div
                                class="bar-fill status-{{ $status }}"
                                style="width: {{ $percentage }}%;"
                            ></div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    No incident records available yet.
                </div>
            @endif
        </div>

        <div class="panel">
            <h3>Incidents by Severity</h3>

            @if($totalIncidents > 0)
                @foreach(['low', 'medium', 'high', 'critical'] as $severity)
                    @php
                        $count = $severityCounts->get($severity, 0);
                        $percentage = ($count / $totalIncidents) * 100;
                    @endphp

                    <div class="metric-row">
                        <div class="metric-label">
                            <span>{{ ucfirst($severity) }}</span>
                            <span class="metric-value">{{ $count }}</span>
                        </div>

                        <div class="bar-track">
                            <div
                                class="bar-fill severity-{{ $severity }}"
                                style="width: {{ $percentage }}%;"
                            ></div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    No severity records available yet.
                </div>
            @endif
        </div>

        <div class="panel">
            <h3>Incidents by Barangay</h3>

            @forelse($barangayBreakdown as $item)
                <div class="barangay-list">
                    <div class="barangay-item">
                        <span>
                            {{ $item->barangay?->name ?? 'Unknown Barangay' }}
                        </span>

                        <span class="barangay-count">
                            {{ $item->total }} incidents
                        </span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    No Barangay incident records available yet.
                </div>
            @endforelse
        </div>

        <div class="panel">
            <h3>Monitoring Information</h3>

            <div class="barangay-list">
                <div class="barangay-item">
                    <span>Incident Workflow</span>
                    <span class="barangay-count">5 Stages</span>
                </div>

                <div class="barangay-item">
                    <span>Initial Status</span>
                    <span class="barangay-count">Reported</span>
                </div>

                <div class="barangay-item">
                    <span>Final Status</span>
                    <span class="barangay-count">Closed</span>
                </div>

                <div class="barangay-item">
                    <span>Data Source</span>
                    <span class="barangay-count">Database</span>
                </div>
            </div>
        </div>

    </section>

</main>

<footer class="footer">
    © 2026 MDRRMO | Incident Monitoring System
</footer>

</body>
</html>