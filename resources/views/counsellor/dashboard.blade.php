@extends('layouts.app')

@section('title', 'Counsellor Dashboard')

@section('content')
<h3 class="mb-4">Counsellor Dashboard</h3>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card text-center border-danger h-100">
            <div class="card-body">
                <h2 class="mb-0 text-danger">{{ $highCount }}</h2>
                <small class="text-muted">High Risk (Institution)</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-warning h-100">
            <div class="card-body">
                <h2 class="mb-0 text-warning">{{ $moderateCount }}</h2>
                <small class="text-muted">Moderate Risk (Institution)</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100 {{ $openCases === 0 && ($highCount + $moderateCount) > 0 ? 'border-warning' : '' }}">
            <div class="card-body">
                <h2 class="mb-0">{{ $openCases }}</h2>
                <small class="text-muted">Open / Monitoring Cases</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body">
                <h2 class="mb-0">{{ $myAssignedCount }}</h2>
                <small class="text-muted">Assigned to Me</small>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('counsellor.risk.index') }}" class="btn btn-primary">Risk Overview</a>
    <a href="{{ route('counsellor.cases.index') }}" class="btn btn-outline-primary">Manage Cases</a>
    <a href="{{ route('counsellor.alerts.index') }}" class="btn btn-outline-primary">Alert Log</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('counsellor.students.search') }}" class="d-flex gap-2">
            <input type="text" name="matric_no" class="form-control" placeholder="Look up a student by matric number...">
            <button class="btn btn-outline-primary text-nowrap" type="submit">Find</button>
        </form>
    </div>
</div>

@if ($myAssignedCount > 0)
<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">My Assigned Students — Flagged</h6>
        @forelse ($myFlaggedAssigned as $student)
            @php $latest = $student->riskScores->first(); @endphp
            <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <a href="{{ route('counsellor.students.show', $student) }}" class="text-decoration-none">
                    {{ $student->matric_no }} — {{ $student->fullName() }}
                </a>
                <span class="badge bg-{{ $latest?->risk_tier === 'high' ? 'danger' : 'warning' }} text-capitalize">{{ $latest?->risk_tier }}</span>
            </div>
        @empty
            <p class="text-muted mb-0">None of your assigned students are currently flagged.</p>
        @endforelse
    </div>
</div>
@endif

<div class="card">
    <div class="card-body">
        <h6 class="card-title">Recent Alerts (Institution-Wide)</h6>
        @forelse ($recentAlerts as $alert)
            <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div>
                    <div>{{ $alert->student->matric_no }} — {{ $alert->student->fullName() }}</div>
                    <small class="text-muted">{{ $alert->generated_at->diffForHumans() }}</small>
                </div>
                <span class="badge bg-{{ $alert->risk_tier === 'high' ? 'danger' : 'warning' }} text-capitalize">{{ $alert->risk_tier }}</span>
            </div>
        @empty
            <p class="text-muted mb-0">No alerts yet.</p>
        @endforelse
    </div>
</div>
@endsection