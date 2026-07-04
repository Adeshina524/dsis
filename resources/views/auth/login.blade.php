@extends('layouts.app')

@section('title', 'Log In')

@section('content')
<style>
    .auth-shell {
        min-height: 100vh;
        display: flex;
    }
    .auth-brand-panel {
        flex: 1;
        background: linear-gradient(160deg, var(--dsis-primary, #14532d), #0c3a1f);
        color: #fff;
        padding: 48px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .auth-brand-panel .badge-tag {
        background: var(--dsis-accent, #ca8a04);
        color: #1a1a1a;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
        margin-bottom: 20px;
        width: fit-content;
    }
    .auth-brand-panel h1 {
        font-size: 1.9rem;
        font-weight: 700;
        margin-bottom: 14px;
    }
    .auth-brand-panel p {
        color: rgba(255,255,255,0.8);
        max-width: 380px;
        line-height: 1.6;
    }
    .auth-form-panel {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 24px;
        background: #fff;
    }
    .auth-form-inner {
        width: 100%;
        max-width: 380px;
    }
    .auth-form-inner h4 {
        font-weight: 700;
        margin-bottom: 4px;
    }
    .auth-form-inner .subtitle {
        color: #777;
        margin-bottom: 24px;
        font-size: 0.9rem;
    }
    .auth-form-inner .form-control {
        padding: 10px 14px;
    }
    .auth-form-inner .btn-primary {
        padding: 10px;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .auth-shell { flex-direction: column; min-height: auto; }
        .auth-brand-panel {
            padding: 28px 24px;
            text-align: center;
            align-items: center;
        }
        .auth-brand-panel h1 { font-size: 1.4rem; }
        .auth-brand-panel p { display: none; }
        .auth-form-panel { padding: 32px 20px 48px; }
    }
</style>

<div class="auth-shell">
    <div class="auth-brand-panel">
        <span class="badge-tag">FUTA Student Wellbeing</span>
        <h1>Decision Support Information System</h1>
        <p>A monitoring platform that helps FUTA identify students who may need support early, combining wellbeing surveys, academic data, and counsellor insight into one place.</p>
    </div>

    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h4>Welcome back</h4>
            <p class="subtitle">Log in to continue to your dashboard.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div class="small">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Log In</button>
            </form>

            <p class="text-center mt-4 mb-0 small text-muted">
                Not registered? <a href="{{ route('register') }}" class="fw-semibold" style="color: var(--dsis-primary, #14532d);">Create a student account</a>
            </p>
        </div>
    </div>
</div>
@endsection