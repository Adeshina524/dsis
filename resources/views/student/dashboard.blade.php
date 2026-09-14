@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<h3 class="mb-1">Welcome, {{ $student?->fullName() ?? auth()->user()->name }}</h3>
<p class="text-muted mb-4">{{ $student?->matric_no }} — {{ $student?->department }}, {{ $student?->level }} Level</p>

<div class="card mb-3">
    <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
        <div>
            <h6 class="mb-1">Your Current Status</h6>
            @if ($latestRisk)
                <span class="badge bg-{{ $latestRisk->risk_tier === 'high' ? 'danger' : ($latestRisk->risk_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize fs-6 px-3 py-2">
                    {{ $latestRisk->risk_tier }} Risk
                </span>
                <span class="text-muted small ms-2">as of {{ $latestRisk->score_date->format('d M Y') }}</span>
            @else
                <span class="text-muted">Not yet scored. Submit the survey to get started.</span>
            @endif
        </div>
    </div>
</div>

@if (!empty($recommendations))
<div class="card mb-3">
    <div class="card-body">
        <h6 class="card-title">Suggested for You</h6>
        <ul class="mb-0 ps-3">
            @foreach ($recommendations as $rec)
                <li class="small mb-1">{{ $rec }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-12 col-md-7">
        <div class="card h-100">
            <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                    <h6 class="mb-1">Wellbeing Survey</h6>
                    <p class="text-muted mb-0 small">Take a few minutes to check in with yourself periodically.</p>
                </div>
                <a href="{{ route('student.survey.show') }}" class="btn btn-primary text-nowrap">Take Survey</a>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="mb-2">Latest Composite Score</h6>
                @if ($latest)
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="display-6 fw-bold">{{ number_format($latest->composite_score, 2) }}</span>
                        <span class="text-muted">/ 5.00</span>
                    </div>
                    <small class="text-muted">Last submitted {{ $latest->survey_date->format('d M Y') }}</small>
                @else
                    <p class="text-muted mb-0">No submissions yet. Take the survey to see your score.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($latest)
<div class="row g-3 mb-4">
    @php
        $subscales = [
            'Academic' => $latest->academic_score,
            'Psychological' => $latest->psychological_score,
            'Financial' => $latest->financial_score,
            'Social' => $latest->social_score,
            'Physical' => $latest->physical_score,
        ];
    @endphp
    @foreach ($subscales as $label => $value)
        <div class="col-6 col-md-4 col-lg">
            <div class="card text-center h-100">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold">{{ number_format($value, 1) }}</div>
                    <small class="text-muted">{{ $label }}</small>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif

@if ($records && $records->count() >= 2)
    <div class="card">
        <div class="card-body">
            <h6 class="card-title">Your Wellbeing Trend</h6>
            <canvas id="trendChart" height="160" style="max-height: 220px;"></canvas>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script>
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($records->pluck('survey_date')->map(fn($d) => $d->format('d M'))->values()) !!},
            datasets: [{
                label: 'Composite Wellbeing Score',
                data: {!! json_encode($records->pluck('composite_score')->values()) !!},
                borderColor: '#14532d',
                backgroundColor: 'rgba(20,83,45,0.08)',
                fill: true,
                tension: 0.3,
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: { y: { min: 1, max: 5 } },
        },
    });
    </script>
@elseif ($latest)
    <p class="text-muted small mt-2">Submit the survey again later to start seeing your trend over time.</p>
@endif
@endsection