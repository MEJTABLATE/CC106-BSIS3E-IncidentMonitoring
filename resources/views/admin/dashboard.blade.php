<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MDRRMO | Admin Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #172b4d, #526d91, #e69b79, #f5c58b);
            padding: 30px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
            color: white;
        }

        .header h1 { font-size: 27px; }

        .header p {
            margin-top: 6px;
            color: #f4e9e2;
        }

        .logout button {
            padding: 11px 20px;
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 9px;
            background: rgba(255,255,255,.15);
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .welcome {
            background: rgba(255,255,255,.94);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        .welcome h2 {
            color: #243b5a;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #718096;
            line-height: 1.6;
        }

        .section-title {
            color: white;
            margin-bottom: 18px;
            font-size: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .card {
            display: block;
            background: rgba(255,255,255,.94);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,.10);
            text-decoration: none;
            color: inherit;
            transition: transform .2s, box-shadow .2s;
        }

        a.card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,.18);
        }

        .card .icon {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .card h3 {
            color: #243b5a;
            margin-bottom: 9px;
        }

        .card p {
            color: #718096;
            font-size: 14px;
            line-height: 1.5;
        }

        .card .card-link {
            display: inline-block;
            margin-top: 15px;
            color: #315b43;
            font-size: 13px;
            font-weight: bold;
        }

        .notice {
            margin-top: 25px;
            padding: 18px;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 12px;
            color: white;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            color: #f4e9e2;
            font-size: 12px;
            margin-top: 35px;
        }

        @media(max-width: 600px) {
            .header h1 { font-size: 22px; }
            .welcome { padding: 22px; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div>
            <h1>🚨 MDRRMO Dashboard</h1>
            <p>Municipal Disaster Risk Reduction and Management Office</p>
        </div>

        <form class="logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Sign Out</button>
        </form>
    </header>

    <section class="welcome">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>
            You are logged in as an MDRRMO administrator.
            Monitor incident reports, coordinate response activities,
            and oversee reports submitted by different Barangays.
        </p>
    </section>

    <h2 class="section-title">Management Overview</h2>

    <section class="grid">

        {{-- INCIDENT REPORTS --}}
        <a href="{{ route('admin.incidents.index') }}" class="card">
            <div class="icon">📋</div>
            <h3>Incident Reports</h3>
            <p>Review and monitor incident reports submitted by Barangays.</p>
            <span class="card-link">View Incident Reports →</span>
        </a>

        {{-- MANAGE BARANGAYS --}}
        <div class="card">
            <div class="icon">🏘️</div>
            <h3>Manage Barangays</h3>
            <p>Manage the Barangay records and their assigned user accounts.</p>
            <span class="card-link">Coming Soon</span>
        </div>

        {{-- INCIDENT UPDATES --}}
        <a href="{{ route('admin.updates.index') }}" class="card">
            <div class="icon">🔄</div>
            <h3>Incident Updates</h3>
            <p>View the complete history of incident status changes, remarks, and recorded actions.</p>
            <span class="card-link">View Update History →</span>
        </a>

        {{-- MONITORING OVERVIEW --}}
        {{-- MONITORING OVERVIEW --}}
        <a href="{{ route('admin.monitoring.index') }}" class="card">
            <div class="icon">📊</div>
            <h3>Monitoring Overview</h3>
            <p>View incident statistics, severity levels, response progress, and Barangay breakdowns.</p>
            <span class="card-link">View Monitoring →</span>
        </a>

    </section>

    <div class="notice">
        <strong>Administrator Access:</strong>
        You have authorized access to incident reports across all Barangays.
        All incident status changes should be recorded in the system history.
    </div>

    <footer>
        © 2026 Incident Monitoring System | MDRRMO Administration
    </footer>

</div>

</body>
</html>