@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
    <div>
        <h3 class="mb-1">{{ $student->fullName() }}</h3>
        <p class="text-muted mb-0">{{ $student->matric_no }} &middot; {{ $student->department }} &middot; {{ $student->level }} Level</p>
    </div>
    <div class="text-end">
        @if ($latestRisk)
            <span class="badge bg-{{ $latestRisk->risk_tier === 'high' ? 'danger' : ($latestRisk->risk_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize fs-6 px-3 py-2">
                {{ $latestRisk->risk_tier }} Risk
            </span>
        @else
            <span class="badge bg-secondary">Not yet scored</span>
        @endif
        <div class="small text-muted mt-1">
            Assigned to: {{ $student->assignedCounsellor->name ?? 'Unassigned' }}
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-7">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title">Wellbeing Trend</h6>
                @if ($wellbeingRecords->count() >= 2)
                    <canvas id="profileTrendChart" height="150" style="max-height: 200px;"></canvas>
                @elseif ($latestWellbeing)
                    <p class="mb-0">Composite score: <strong>{{ $latestWellbeing->composite_score }}</strong> ({{ $latestWellbeing->survey_date->format('d M Y') }})</p>
                    <p class="text-muted small">Needs a second submission to show a trend.</p>
                @else
                    <p class="text-muted mb-0">No survey submissions yet.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title">Risk Score History</h6>
                @forelse ($riskHistory as $rs)
                    <div class="py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between small">
                            <span>{{ $rs->score_date->format('d M Y') }}</span>
                            <span class="badge bg-{{ $rs->risk_tier === 'high' ? 'danger' : ($rs->risk_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize">{{ $rs->risk_tier }}</span>
                        </div>
                        @if (!empty($rs->triggered_rules))
                            <div class="small text-muted mt-1">Triggered: {{ implode(', ', $rs->triggered_rules) }}</div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small mb-0">No scoring history yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title">Academic</h6>
                @forelse ($academicRecords as $r)
                    <div class="small py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>{{ $r->semester }}</div>
                        <div class="text-muted">GPA {{ $r->gpa_current }} &middot; Attendance {{ $r->attendance_pct }}%
                            @if ($r->on_probation)<span class="badge bg-danger ms-1">Probation</span>@endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No academic records.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title">LMS Engagement</h6>
                @forelse ($lmsRecords as $r)
                    <div class="small py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>Week of {{ $r->week_start->format('d M') }}</div>
                        <div class="text-muted">{{ $r->logins }} logins &middot; {{ $r->late_submissions }} late</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No LMS data.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="card-title">Financial</h6>
                @forelse ($financialRecords as $r)
                    <div class="small py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>{{ $r->semester }} — <span class="text-capitalize">{{ $r->fee_status }}</span></div>
                        <div class="text-muted">Outstanding: ₦{{ number_format($r->outstanding_amount, 2) }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No financial records.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="card-title mb-0">Case History</h6>
            <a href="{{ route('counsellor.cases.index') }}" class="btn btn-sm btn-outline-primary">Open New Case</a>
        </div>
        @forelse ($cases as $case)
            <div class="py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex justify-content-between">
                    <span class="text-capitalize">{{ str_replace('_', ' ', $case->concern_category) }}</span>
                    <span class="badge bg-{{ $case->status === 'closed' ? 'secondary' : ($case->status === 'monitoring' ? 'warning' : 'success') }} text-capitalize">{{ $case->status }}</span>
                </div>
                <small class="text-muted">Opened {{ $case->open_date->format('d M Y') }} by {{ $case->counsellor->name }}</small>
            </div>
        @empty
            <p class="text-muted mb-0">No cases on file.</p>
        @endforelse
    </div>
</div>

@if ($wellbeingRecords->count() >= 2)
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('profileTrendChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($wellbeingRecords->pluck('survey_date')->map(fn($d) => $d->format('d M'))->values()) !!},
        datasets: [{
            label: 'Composite Score',
            data: {!! json_encode($wellbeingRecords->pluck('composite_score')->values()) !!},
            borderColor: '#14532d',
            backgroundColor: 'rgba(20,83,45,0.08)',
            fill: true,
            tension: 0.3,
        }],
    },
    options: { maintainAspectRatio: false, scales: { y: { min: 1, max: 5 } } },
});
</script>
@endif
@endsection