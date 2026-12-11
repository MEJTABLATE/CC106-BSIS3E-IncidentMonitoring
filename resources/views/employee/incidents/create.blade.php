<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report an Incident | Incident Monitoring</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 18px;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #172b4d, #526d91, #e69b79, #f5c58b);
            color: #26344a;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .card {
            background: rgba(255, 255, 255, 0.94);
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.18);
        }

        h1 {
            margin-top: 0;
            color: #243b5a;
        }

        .subtitle {
            color: #68768a;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ccd4df;
            border-radius: 10px;
            font: inherit;
            background: white;
        }

        textarea {
            min-height: 125px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #526d91;
            box-shadow: 0 0 0 3px rgba(82, 109, 145, 0.12);
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 20px;
            background: #fff0f0;
            color: #a12626;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        button, .cancel {
            padding: 13px 22px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #344f75;
            color: white;
        }

        button:hover {
            background: #243b5a;
        }

        .cancel {
            background: #e8edf3;
            color: #344f75;
        }

        @media (max-width: 600px) {
            .card {
                padding: 23px 18px;
            }

            .buttons {
                flex-direction: column;
            }

            button, .cancel {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('employee.dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="card">

        <h1>📝 Report an Incident</h1>

        <p class="subtitle">
            Submit an incident report to the MDRRMO for verification and response.
        </p>

        <p>
            <strong>Assigned Barangay:</strong>
            {{ auth()->user()->barangay?->name ?? 'Not assigned' }}
        </p>

        @if ($errors->any())
            <div class="alert">
                Please correct the following errors:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employee.incidents.store') }}">
            @csrf

            <div class="form-group">
                <label for="title">Incident Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Example: Flooding in residential area"
                    maxlength="255"
                    required
                >
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="incident_type">Incident Type</label>
                <select id="incident_type" name="incident_type" required>
                    <option value="">Select incident type</option>
                    @foreach (['Flood', 'Fire', 'Landslide', 'Typhoon', 'Earthquake', 'Road Accident', 'Other'] as $type)
                        <option value="{{ $type }}" {{ old('incident_type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('incident_type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="location">Incident Location</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location') }}"
                    placeholder="Enter the affected area or location"
                    maxlength="255"
                    required
                >
                @error('location')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="severity">Severity Level</label>
                <select id="severity" name="severity" required>
                    <option value="">Select severity</option>
                    <option value="low" {{ old('severity') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('severity') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('severity') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ old('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
                @error('severity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Incident Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Describe what happened, the affected area, and any immediate concerns..."
                    maxlength="5000"
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit">Submit Incident Report</button>
                <a href="{{ route('employee.dashboard') }}" class="cancel">Cancel</a>
            </div>

        </form>
    </div>
</div>
</body>
</html>