<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Incident Report | Incident Monitoring</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6f2;
            color: #26352c;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        h1 {
            color: #315b43;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #68776c;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd7cd;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        button, .back {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #315b43;
            color: white;
        }

        .back {
            background: #e8eee9;
            color: #315b43;
        }

        button:hover {
            background: #244632;
        }

        @media (max-width: 500px) {
            .container {
                padding: 22px;
            }

            .actions > * {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Incident Report</h1>

    <p class="subtitle">
        Update the information in your incident report.
        Only reports with Reported status can be edited.
    </p>

    <form action="{{ route('employee.incidents.update', $incident) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label for="title">Incident Title</label>
        <input type="text"
               id="title"
               name="title"
               value="{{ old('title', $incident->title) }}"
               required>
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="incident_type">Incident Type</label>
        <select id="incident_type" name="incident_type" required>
            @foreach (['Flood', 'Fire', 'Landslide', 'Typhoon', 'Earthquake', 'Road Accident', 'Other'] as $type)
                <option value="{{ $type }}"
                    {{ old('incident_type', $incident->incident_type) === $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('incident_type')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="location">Incident Location</label>
        <input type="text"
               id="location"
               name="location"
               value="{{ old('location', $incident->location) }}"
               required>
        @error('location')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="severity">Severity</label>
        <select id="severity" name="severity" required>
            @foreach (['low', 'medium', 'high', 'critical'] as $level)
                <option value="{{ $level }}"
                    {{ old('severity', $incident->severity) === $level ? 'selected' : '' }}>
                    {{ ucfirst($level) }}
                </option>
            @endforeach
        </select>
        @error('severity')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="description">Incident Description</label>
        <textarea id="description"
                  name="description"
                  required>{{ old('description', $incident->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="actions">
            <button type="submit">Save Changes</button>

            <a class="back"
               href="{{ route('employee.incidents.show', $incident) }}">
                Cancel
            </a>
        </div>

    </form>

</div>

</body>
</html>