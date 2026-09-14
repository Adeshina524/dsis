@extends('layouts.app')

@section('title', 'Counsellor Cases')

@section('content')
<style>
    .case-card {
        border-left: 4px solid #d8d8d2;
    }
    .case-card.status-open { border-left-color: #198754; }
    .case-card.status-monitoring { border-left-color: #ca8a04; }
    .case-card.status-closed { border-left-color: #888; opacity: 0.85; }

    .category-pill {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .category-academic { background: #e6f1fb; color: #0c447c; }
    .category-financial { background: #faeeda; color: #854f0b; }
    .category-mental_health { background: #fbeaf0; color: #72243e; }
    .category-personal_social { background: #eeedfe; color: #3c3489; }

    .risk-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }
    .risk-0 { background: #ccc; }
    .risk-1 { background: #198754; }
    .risk-2 { background: #ca8a04; }
    .risk-3 { background: #dc3545; }

    #addCaseForm { display: none; }
    #addCaseForm.open { display: block; }

    @media (max-width: 576px) {
        .case-update-row .col-md-3,
        .case-update-row .col-md-7,
        .case-update-row .col-md-2 {
            margin-bottom: 8px;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Counsellor Cases</h3>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addCaseForm').classList.toggle('open')">
        + Open New Case
    </button>
</div>

<div class="card mb-4" id="addCaseForm">
    <div class="card-body">
        <h6 class="card-title">Open New Case</h6>
        <form method="POST" action="{{ route('counsellor.cases.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small text-muted">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select student</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->student_id }}">{{ $s->matric_no }} — {{ $s->fullName() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small text-muted">Concern Category</label>
                    <select name="concern_category" class="form-select" required>
                        <option value="academic">Academic</option>
                        <option value="financial">Financial</option>
                        <option value="mental_health">Mental Health</option>
                        <option value="personal_social">Personal/Social</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label small text-muted">Risk Rating</label>
                    <select name="counsellor_risk_rating" class="form-select" required>
                        <option value="0">0 — None</option>
                        <option value="1">1 — Low</option>
                        <option value="2">2 — Moderate</option>
                        <option value="3">3 — High</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small text-muted">Intervention Type</label>
                    <input type="text" name="intervention_type" class="form-control" placeholder="e.g. Counselling referral">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small text-muted">Action Plan</label>
                <textarea name="action_plan" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Open Case</button>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0">All Cases</h6>
    <span class="text-muted small">{{ $cases->count() }} total</span>
</div>

@forelse ($cases as $case)
    <div class="card mb-3 case-card status-{{ $case->status }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <div class="fw-semibold"><a href="{{ route('counsellor.students.show', $case->student) }}" class="text-decoration-none">{{ $case->student->fullName() }}</a></div>
                    <small class="text-muted">{{ $case->student->matric_no }} &middot; Opened {{ $case->open_date->format('d M Y') }} by {{ $case->counsellor->name }}</small>
                </div>
                <div class="d-flex align-items-center gap-2 align-self-start">
                    <span class="badge bg-{{ $case->status === 'closed' ? 'secondary' : ($case->status === 'monitoring' ? 'warning' : 'success') }} text-capitalize">
                        {{ $case->status }}
                    </span>
                    <a href="{{ route('counsellor.cases.show', $case) }}" class="small">View History</a>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap mt-3 mb-2">
                <span class="category-pill category-{{ $case->concern_category }}">{{ str_replace('_', ' ', $case->concern_category) }}</span>
                <span class="small text-muted">
                    <span class="risk-dot risk-{{ $case->counsellor_risk_rating }}"></span>
                    Risk rating {{ $case->counsellor_risk_rating }}/3
                </span>
                @if ($case->intervention_type)
                    <span class="small text-muted">{{ $case->intervention_type }}</span>
                @endif
            </div>

            @if ($case->action_plan)
                <p class="mb-1 small"><strong>Action Plan:</strong> {{ $case->action_plan }}</p>
            @endif
            @if ($case->outcome)
                <p class="mb-1 small text-muted"><strong>Outcome:</strong> {{ $case->outcome }}</p>
            @endif

            <form method="POST" action="{{ route('counsellor.cases.update', $case) }}" class="mt-3 pt-3 border-top case-update-row">
                @csrf
                @method('PATCH')
                <div class="row g-2">
                    <div class="col-12 col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="open" @selected($case->status === 'open')>Open</option>
                            <option value="monitoring" @selected($case->status === 'monitoring')>Monitoring</option>
                            <option value="closed" @selected($case->status === 'closed')>Closed</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-7">
                        <input type="text" name="outcome" class="form-control form-control-sm" placeholder="Outcome notes" value="{{ $case->outcome }}">
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            No cases yet. Click <strong>+ Open New Case</strong> above to log your first one.
        </div>
    </div>
@endforelse
@endsection