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
        <tr><th>Student</th><th>Department</th><th>Level</th><th>Risk Tier</th><th>Score Date</th></tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            @php $latest = $student->riskScores->first(); @endphp
            <tr class="{{ $latest?->risk_tier === 'high' ? 'table-danger' : ($latest?->risk_tier === 'moderate' ? 'table-warning' : '') }}">
                <td>{{ $student->matric_no }} — {{ $student->fullName() }}</td>
                <td>{{ $student->department }}</td>
                <td>{{ $student->level }}</td>
                <td>
                    @if ($latest)
                        <span class="badge bg-{{ $latest->risk_tier === 'high' ? 'danger' : ($latest->risk_tier === 'moderate' ? 'warning' : 'success') }} text-capitalize">
                            {{ $latest->risk_tier }}
                        </span>
                    @else
                        <span class="text-muted">Not yet scored</span>
                    @endif
                </td>
                <td>{{ $latest?->score_date?->format('d M Y') ?? '—' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection