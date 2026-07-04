@extends('layouts.app')

@section('title', 'Wellbeing Survey')

@section('content')
<style>
    .survey-progress-wrap {
        position: sticky;
        top: 0;
        background: var(--dsis-bg, #f7f7f5);
        padding: 12px 0;
        z-index: 10;
        margin-bottom: 8px;
    }
    .survey-progress-bar {
        height: 8px;
        border-radius: 4px;
        background: #e5e5e0;
        overflow: hidden;
    }
    .survey-progress-fill {
        height: 100%;
        background: var(--dsis-primary, #14532d);
        width: 0%;
        transition: width 0.25s ease;
    }
    .subscale-card .card-header {
        border-bottom: none;
        font-weight: 600;
        color: #fff;
        border-radius: 10px 10px 0 0 !important;
    }
    .subscale-psychological .card-header { background: #14532d; }
    .subscale-agitation    .card-header { background: #166534; }
    .subscale-academic     .card-header { background: #0e7490; }
    .subscale-financial    .card-header { background: #ca8a04; }
    .subscale-physical     .card-header { background: #7c3aed; }
    .subscale-social       .card-header { background: #0f766e; }

    .question-block:not(:last-child) {
        border-bottom: 1px solid #eee;
        margin-bottom: 18px;
        padding-bottom: 18px;
    }
    .question-text {
        font-weight: 500;
        margin-bottom: 12px;
        line-height: 1.5;
    }
    .answer-pills {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 6px;
    }
    @media (max-width: 480px) {
        .answer-pills { gap: 3px; }
        .answer-pill-label { font-size: 0.6rem; min-height: 52px; }
        .answer-pill-label .num { font-size: 0.85rem; }
    }
    .answer-pill { position: relative; }
    .answer-pill input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        cursor: pointer;
    }
    .answer-pill-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        border: 1.5px solid #d8d8d2;
        border-radius: 8px;
        padding: 8px 2px;
        font-size: 0.68rem;
        color: #555;
        cursor: pointer;
        transition: all 0.12s;
        min-height: 58px;
        line-height: 1.2;
    }
    .answer-pill-label .num {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 3px;
    }
    .answer-pill input:checked + .answer-pill-label {
        background: var(--dsis-primary, #14532d);
        border-color: var(--dsis-primary, #14532d);
        color: #fff;
    }
    .answer-pill input:focus-visible + .answer-pill-label {
        outline: 2px solid var(--dsis-accent, #ca8a04);
        outline-offset: 2px;
    }
    .section-description {
        font-size: 0.875rem;
        color: #666;
        margin-top: 4px;
        margin-bottom: 0;
    }
</style>

@php $scales = config('wishes.scales'); @endphp

<div class="survey-progress-wrap">
    <div class="d-flex justify-content-between small text-muted mb-1">
        <span>Wellbeing Survey</span>
        <span id="progressText">0 / {{ collect($subscales)->sum(fn($s) => count($s['items'])) }} answered</span>
    </div>
    <div class="survey-progress-bar">
        <div class="survey-progress-fill" id="progressFill"></div>
    </div>
</div>

<p class="text-muted mb-4">Please answer honestly — your responses are used to support you, not to penalise you. This takes about 5 minutes.</p>

@if ($errors->any())
    <div class="alert alert-danger">Please answer every question before submitting.</div>
@endif

<form method="POST" action="{{ route('student.survey.store') }}" id="surveyForm">
    @csrf

    @foreach ($subscales as $key => $subscale)
        @php $scaleLabels = $scales[$subscale['scale']]; @endphp

        <div class="card mb-4 subscale-card subscale-{{ $key }}">
            <div class="card-header">
                {{ $subscale['label'] }}
                @if (!empty($subscale['description']))
                    <p class="section-description fw-normal mt-1 mb-0">{{ $subscale['description'] }}</p>
                @endif
            </div>
            <div class="card-body">
                @foreach ($subscale['items'] as $item)
                    <div class="question-block">
                        <p class="question-text">{{ $item['text'] }}</p>
                        <div class="answer-pills">
                            @foreach ($scaleLabels as $val => $label)
                                <div class="answer-pill">
                                    <input
                                        type="radio"
                                        name="{{ $item['key'] }}"
                                        id="{{ $item['key'] }}_{{ $val }}"
                                        value="{{ $val }}"
                                        required
                                        class="survey-radio"
                                    >
                                    <label class="answer-pill-label" for="{{ $item['key'] }}_{{ $val }}">
                                        <span class="num">{{ $val }}</span>
                                        <span>{{ $label }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <button type="submit" class="btn btn-primary w-100 mb-4 py-2">Submit Survey</button>
</form>

<script>
    const radios = document.querySelectorAll('.survey-radio');
    const total  = new Set([...radios].map(r => r.name)).size;
    const fill   = document.getElementById('progressFill');
    const text   = document.getElementById('progressText');

    function updateProgress() {
        const answered = new Set(
            [...radios].filter(r => r.checked).map(r => r.name)
        ).size;
        const pct = total > 0 ? Math.round((answered / total) * 100) : 0;
        fill.style.width = pct + '%';
        text.textContent = `${answered} / ${total} answered`;
    }

    radios.forEach(r => r.addEventListener('change', updateProgress));
    updateProgress();
</script>
@endsection