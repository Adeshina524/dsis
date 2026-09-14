@extends('layouts.app')

@section('title', 'Wellbeing Report')

@section('content')
<style>
    .stat-card {
        border-radius: 12px;
        border: none;
        padding: 20px;
        height: 100%;
    }
    .stat-card .stat-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .stat-card .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1;
    }
    .stat-card .stat-sub {
        font-size: 0.78rem;
        margin-top: 4px;
    }

    .stat-total { background: #14532d; color: #fff; }
    .stat-total .stat-sub { opacity: 0.75; }

    .stat-low { background: #e6f4ed; }
    .stat-low .stat-label { color: #166534; }
    .stat-low .stat-value { color: #14532d; }
    .stat-low .stat-sub { color: #4a7c59; }

    .stat-moderate { background: #fef9ee; }
    .stat-moderate .stat-label { color: #92400e; }
    .stat-moderate .stat-value { color: #ca8a04; }
    .stat-moderate .stat-sub { color: #a16207; }

    .stat-high { background: #fef2f2; }
    .stat-high .stat-label { color: #991b1b; }
    .stat-high .stat-value { color: #dc3545; }
    .stat-high .stat-sub { color: #b91c1c; }

    .dept-bar-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    .dept-bar-label {
        flex: 0 0 180px;
        font-size: 0.85rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--bs-body-color);
    }
    .dept-bar-track {
        flex: 1;
        height: 8px;
        background: #eee;
        border-radius: 4px;
        overflow: hidden;
    }
    .dept-bar-fill {
        height: 100%;
        background: #14532d;
        border-radius: 4px;
        transition: width 0.6s ease;
    }
    .dept-bar-count {
        flex: 0 0 28px;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: right;
        color: #555;
    }
    @media (max-width: 576px) {
        .dept-bar-label { flex: 0 0 120px; font-size: 0.78rem; }
        .stat-card .stat-value { font-size: 1.8rem; }
    }

    .flagged-badge {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: capitalize;
        white-space: nowrap;
    }
    .flagged-high { background: #fef2f2; color: #b91c1c; }
    .flagged-moderate { background: #fef9ee; color: #a16207; }

    .report-section-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
        color: #888;
        margin-bottom: 14px;
    }
</style>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h3 class="mb-0">Wellbeing Report</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.exportCsv') }}" class="btn btn-sm btn-outline-primary">Download CSV</a>
        <a href="{{ route('admin.reports.print') }}" target="_blank" class="btn btn-sm btn-outline-primary">Print / Save PDF</a>
    </div>
</div>

{{-- Stat cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-total">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ $totalStudents }}</div>
            <div class="stat-sub">{{ $unscored }} not yet scored</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-low">
            <div class="stat-label">Low Risk</div>
            <div class="stat-value">{{ $tierCounts['low'] }}</div>
            <div class="stat-sub">
                @if ($totalStudents > 0)
                    {{ $tierCounts['low'] > 0 ? round(($tierCounts['low'] / $totalStudents) * 100) : 0 }}% of students
                @endif
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-moderate">
            <div class="stat-label">Moderate Risk</div>
            <div class="stat-value">{{ $tierCounts['moderate'] }}</div>
            <div class="stat-sub">
                @if ($totalStudents > 0)
                    {{ $tierCounts['moderate'] > 0 ? round(($tierCounts['moderate'] / $totalStudents) * 100) : 0 }}% of students
                @endif
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-high">
            <div class="stat-label">High Risk</div>
            <div class="stat-value">{{ $tierCounts['high'] }}</div>
            <div class="stat-sub">
                @if ($totalStudents > 0)
                    {{ $tierCounts['high'] > 0 ? round(($tierCounts['high'] / $totalStudents) * 100) : 0 }}% of students
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Chart + Department breakdown --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="report-section-title">Risk Distribution</div>
                <div style="position: relative; max-height: 240px;">
                    <canvas id="riskChart"></canvas>
                </div>
                @if ($tierCounts['low'] + $tierCounts['moderate'] + $tierCounts['high'] === 0)
                    <p class="text-muted text-center small mt-2">No students scored yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-md-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="report-section-title">Enrolment by Department</div>
                @php $maxDept = $byDepartment->max('total') ?: 1; @endphp
                @foreach ($byDepartment as $row)
                    <div class="dept-bar-wrap">
                        <div class="dept-bar-label" title="{{ $row->department }}">{{ $row->department }}</div>
                        <div class="dept-bar-track">
                            <div class="dept-bar-fill" style="width: {{ round(($row->total / $maxDept) * 100) }}%"></div>
                        </div>
                        <div class="dept-bar-count">{{ $row->total }}</div>
                    </div>
                @endforeach
                @if ($byDepartment->isEmpty())
                    <p class="text-muted small">No students registered yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Flagged students table --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="report-section-title mb-0">Flagged Students — Moderate &amp; High Risk</div>
            <span class="text-muted small">{{ $flagged->count() }} student(s) flagged</span>
        </div>

        @if ($flagged->isNotEmpty())
            <div class="table-responsive-wrap">
            <table class="table table-borderless mb-0" style="border-top: 2px solid #f0f0ec;">
                <thead>
                    <tr style="border-bottom: 1px solid #f0f0ec;">
                        <th class="small text-muted fw-semibold ps-0">Student</th>
                        <th class="small text-muted fw-semibold">Department</th>
                        <th class="small text-muted fw-semibold">Level</th>
                        <th class="small text-muted fw-semibold">Tier</th>
                        <th class="small text-muted fw-semibold">Score</th>
                        <th class="small text-muted fw-semibold">Scored On</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($flagged as $score)
                        <tr style="border-bottom: 1px solid #f7f7f5;">
                            <td class="ps-0">
                                <div class="fw-semibold small">{{ $score->student->fullName() }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $score->student->matric_no }}</div>
                            </td>
                            <td class="small align-middle">{{ $score->student->department }}</td>
                            <td class="small align-middle">{{ $score->student->level }}</td>
                            <td class="align-middle">
                                <span class="flagged-badge {{ $score->risk_tier === 'high' ? 'flagged-high' : 'flagged-moderate' }}">
                                    {{ $score->risk_tier }}
                                </span>
                            </td>
                            <td class="small align-middle fw-semibold">{{ $score->risk_value }}</td>
                            <td class="small align-middle text-muted">{{ $score->score_date->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @else
            <div class="text-center text-muted py-5">
                <div class="fs-2 mb-2">✓</div>
                <div>No students currently flagged as Moderate or High risk.</div>
            </div>
        @endif
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('riskChart'), {
    type: 'doughnut',
    data: {
        labels: ['Low', 'Moderate', 'High'],
        datasets: [{
            data: [{{ $tierCounts['low'] }}, {{ $tierCounts['moderate'] }}, {{ $tierCounts['high'] }}],
            backgroundColor: ['#14532d', '#ca8a04', '#dc3545'],
            borderWidth: 0,
            hoverOffset: 6,
        }],
    },
    options: {
        cutout: '70%',
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 16,
                    font: { size: 12, family: 'Inter, sans-serif' },
                },
            },
        },
    },
});
</script>
@endsection