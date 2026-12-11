<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay | Incident Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #243b55, #526d82, #9bb5a3, #e6c7a8);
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
            flex-wrap: wrap;
            gap: 15px;
            color: white;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 27px;
        }

        .header p {
            margin-top: 6px;
            color: #edf2ee;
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
            color: #294b45;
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
            background: rgba(255,255,255,.94);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,.10);
        }

        .card .icon {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .card h3 {
            color: #294b45;
            margin-bottom: 9px;
        }

        .card p {
            color: #718096;
            font-size: 14px;
            line-height: 1.5;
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
            color: #edf2ee;
            font-size: 12px;
            margin-top: 35px;
        }

        @media(max-width: 600px) {
            .header h1 {
                font-size: 22px;
            }

            .welcome {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div>
            <h1>🏘️ Barangay Dashboard</h1>
            <p>Local Incident Reporting and Monitoring</p>
        </div>

        <form class="logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Sign Out</button>
        </form>
    </header>

    <section class="welcome">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>
            You are logged in as a Barangay user.
            Submit incident reports, monitor their progress,
            and receive updates from the MDRRMO.
        </p>
        <p style="margin-top: 12px;">
            <strong>Assigned Barangay:</strong>
            {{ auth()->user()->barangay?->name ?? 'Not yet assigned' }}
        </p>
    </section>

    <h2 class="section-title">Incident Reporting</h2>

    <section class="grid">

        <a href="{{ route('employee.incidents.create') }}"
           class="card"
           style="text-decoration: none; display: block; transition: transform .2s;">
            <div class="icon">📝</div>
            <h3>Report an Incident</h3>
            <p>Submit a new incident report to the MDRRMO for verification and response.</p>
        </a>

        <a href="{{ route('employee.incidents.index') }}"
           class="card"
           style="text-decoration: none; display: block; transition: transform .2s;">
            <div class="icon">📋</div>
            <h3>My Incident Reports</h3>
            <p>View and monitor incident reports submitted by your Barangay.</p>
        </a>

        <a href="{{ route('employee.incidents.status') }}"
           class="card"
           style="text-decoration: none; display: block; transition: transform .2s;">
            <div class="icon">🔄</div>
            <h3>Incident Status</h3>
            <p>Track incident progress, view the latest updates, and monitor response status.</p>
        </a>

    </section>

    <div class="notice">
        <strong>Barangay Access:</strong>
        You can submit and monitor reports associated with your assigned Barangay.
        Only authorized MDRRMO administrators can manage incident status changes.
    </div>

    <footer>
        © 2026 Incident Monitoring System | Barangay Reporting Portal
    </footer>

</div>

</body>
</html>