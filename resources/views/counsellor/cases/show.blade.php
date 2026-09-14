@extends('layouts.app')

@section('title', 'Case History')

@section('content')
<div class="mb-3">
    <a href="{{ route('counsellor.cases.index') }}" class="text-decoration-none small">&larr; Back to Cases</a>
</div>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
    <div>
        <h3 class="mb-1">{{ $case->student->fullName() }}</h3>
        <p class="text-muted mb-0">{{ $case->student->matric_no }} &middot; {{ str_replace('_', ' ', $case->concern_category) }} concern &middot; opened {{ $case->open_date->format('d M Y') }} by {{ $case->counsellor->name }}</p>
    </div>
    <span class="badge bg-{{ $case->status === 'closed' ? 'secondary' : ($case->status === 'monitoring' ? 'warning' : 'success') }} text-capitalize fs-6 px-3 py-2">
        {{ $case->status }}
    </span>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Case Details</h6>
        <p class="mb-1 small"><strong>Risk rating at open:</strong> {{ $case->counsellor_risk_rating }}/3</p>
        @if ($case->intervention_type)
            <p class="mb-1 small"><strong>Intervention type:</strong> {{ $case->intervention_type }}</p>
        @endif
        @if ($case->action_plan)
            <p class="mb-0 small"><strong>Original action plan:</strong> {{ $case->action_plan }}</p>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h6 class="card-title">Update History</h6>

        @forelse ($case->updates as $update)
            <div class="py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="badge bg-{{ $update->status === 'closed' ? 'secondary' : ($update->status === 'monitoring' ? 'warning' : 'success') }} text-capitalize">
                        {{ $update->status }}
                    </span>
                    <small class="text-muted">{{ $update->created_at->format('d M Y, H:i') }} &middot; {{ $update->updatedBy->name }}</small>
                </div>
                @if ($update->notes)
                    <p class="mt-2 mb-0 small">{{ $update->notes }}</p>
                @else
                    <p class="mt-2 mb-0 small text-muted fst-italic">No notes recorded for this update.</p>
                @endif
            </div>
        @empty
            <p class="text-muted mb-0">No updates logged yet — the case is still in its original state.</p>
        @endforelse
    </div>
</div>
@endsection