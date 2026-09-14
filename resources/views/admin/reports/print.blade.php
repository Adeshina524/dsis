<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Wellbeing Report — {{ now()->format('d M Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 32px; color: #222; }
        h1 { font-size: 1.4rem; margin-bottom: 4px; }
        .sub { color: #666; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; font-size: 0.85rem; }
        th { background: #f0f0ec; }
        .stat-row { display: flex; gap: 16px; margin-bottom: 24px; }
        .stat-box { border: 1px solid #ccc; border-radius: 6px; padding: 12px 16px; flex: 1; text-align: center; }
        .stat-box .val { font-size: 1.6rem; font-weight: bold; }
        .no-print { margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>

    <h1>FUTA Student Wellbeing — Institutional Report</h1>
    <div class="sub">Generated {{ now()->format('d M Y, H:i') }}</div>

    <div class="stat-row">
        <div class="stat-box"><div class="val">{{ $totalStudents }}</div>Total Students</div>
        <div class="stat-box"><div class="val">{{ $tierCounts['low'] }}</div>Low Risk</div>
        <div class="stat-box"><div class="val">{{ $tierCounts['moderate'] }}</div>Moderate Risk</div>
        <div class="stat-box"><div class="val">{{ $tierCounts['high'] }}</div>High Risk</div>
    </div>

    <h3>Enrolment by Department</h3>
    <table>
        <thead><tr><th>Department</th><th>Students</th></tr></thead>
        <tbody>
            @foreach ($byDepartment as $row)
                <tr><td>{{ $row->department }}</td><td>{{ $row->total }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Flagged Students — Moderate &amp; High Risk</h3>
    <table>
        <thead><tr><th>Matric No</th><th>Name</th><th>Department</th><th>Level</th><th>Risk Tier</th><th>Score Date</th></tr></thead>
        <tbody>
            @forelse ($flagged as $score)
                <tr>
                    <td>{{ $score->student->matric_no }}</td>
                    <td>{{ $score->student->fullName() }}</td>
                    <td>{{ $score->student->department }}</td>
                    <td>{{ $score->student->level }}</td>
                    <td>{{ ucfirst($score->risk_tier) }}</td>
                    <td>{{ $score->score_date->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No students currently flagged.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>