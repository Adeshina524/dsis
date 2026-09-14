@extends('layouts.app')

@section('title', 'Risk Overview')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Student Risk Overview</h3>
    <form method="POST" action="{{ route('counsellor.risk.recompute') }}">
        @csrf
        <button class="btn btn-primary">Recompute All Scores</button>
    </form>
</div>

<div class="btn-group mb-3 flex-wrap">
    <a href="{{ route('counsellor.risk.index') }}" class="btn btn-sm btn-outline-secondary {{ !$tier ? 'active' : '' }}">All</a>
    <a href="{{ route('counsellor.risk.index', ['tier' => 'high']) }}" class="btn btn-sm btn-outline-danger {{ $tier === 'high' ? 'active' : '' }}">High</a>
    <a href="{{ route('counsellor.risk.index', ['tier' => 'moderate']) }}" class="btn btn-sm btn-outline-warning {{ $tier === 'moderate' ? 'active' : '' }}">Moderate</a>
    <a href="{{ route('counsellor.risk.index', ['tier' => 'low']) }}" class="btn btn-sm btn-outline-success {{ $tier === 'low' ? 'active' : '' }}">Low</a>
</div>

<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Student</th><th>Department</th><th>Level</th><th>Final Tier</th><th>Rule Engine</th><th>Random Forest</th><th>Model</th><th>Score Date</th></tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            @php $latest = $student->riskScores->first(); @endphp
            <tr class="{{ $latest?->risk_tier === 'high' ? 'table-danger' : ($latest?->risk_tier === 'moderate' ? 'table-warning' : '') }}">
                <td><a href="{{ route('counsellor.students.show', $student) }}">{{ $student->matric_no }} — {{ $student->fullName() }}</a></td>
                <td>{{ $student->department }}</td>
                <td>{{ $student->level }}</td>
                <td>
                    @if ($latest)
                        <span class="badge bg-{{ $latest->risk_tier === 'high' ? 'danger' : ($latest->risk_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize">
                            {{ $latest->risk_tier }}
                        </span>
                    @else
                        <span class="text-muted">Not scored</span>
                    @endif
                </td>
                <td>
                    @if ($latest?->rule_tier)
                        <span class="badge bg-{{ $latest->rule_tier === 'high' ? 'danger' : ($latest->rule_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize" style="opacity:0.75;" title="{{ implode(', ', $latest->triggered_rules ?? []) }}">
                            {{ $latest->rule_tier }}
                        </span>
                        @if (!empty($latest->triggered_rules))
                            <div class="small text-muted mt-1">{{ implode(', ', $latest->triggered_rules) }}</div>
                        @endif
                    @else
                        <span class="text-muted small">—</span>
                    @endif
                </td>
                <td>
                    @if ($latest?->rf_tier)
                        <span class="badge bg-{{ $latest->rf_tier === 'high' ? 'danger' : ($latest->rf_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize" style="opacity:0.75;">
                            {{ $latest->rf_tier }}
                        </span>
                    @else
                        <span class="text-muted small">—</span>
                    @endif
                </td>
                <td><small class="text-muted">{{ $latest?->model_version ?? '—' }}</small></td>
                <td>{{ $latest?->score_date?->format('d M Y') ?? '—' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection