@extends('layouts.app')

@section('title', 'Student Registration')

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
        margin-bottom: 10px;
    }
    .auth-brand-panel ul {
        color: rgba(255,255,255,0.85);
        padding-left: 18px;
        font-size: 0.88rem;
        line-height: 1.9;
    }
    .auth-form-panel {
        flex: 1.15;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 24px;
        background: #fff;
    }
    .auth-form-inner {
        width: 100%;
        max-width: 480px;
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
    .auth-form-inner .form-control,
    .auth-form-inner .form-select {
        padding: 9px 12px;
    }
    .auth-form-inner .btn-primary {
        padding: 10px;
        font-weight: 600;
    }
    .consent-box {
        background: #f7f7f5;
        border: 1px solid #e5e5e0;
        border-radius: 8px;
        padding: 14px;
    }
    @media (max-width: 768px) {
        .auth-shell { flex-direction: column; min-height: auto; }
        .auth-brand-panel {
            padding: 24px 24px;
            text-align: center;
            align-items: center;
        }
        .auth-brand-panel h1 { font-size: 1.3rem; }
        .auth-brand-panel p, .auth-brand-panel ul { display: none; }
        .auth-form-panel { padding: 28px 18px 48px; }
    }
</style>

<div class="auth-shell">
    <div class="auth-brand-panel">
        <span class="badge-tag">FUTA Student Wellbeing</span>
        <h1>Create your student account</h1>
        <p>Registering gives you access to:</p>
        <ul>
            <li>Periodic wellbeing check-ins</li>
            <li>Your personal wellbeing trend over time</li>
            <li>A direct, confidential link to the Counselling Unit if you ever need support</li>
        </ul>
    </div>

    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h4>Student registration</h4>
            <p class="subtitle">Takes about two minutes.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div class="small">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">First Name</label>
                        <input type="text" name="firstname" value="{{ old('firstname') }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Last Name</label>
                        <input type="text" name="lastname" value="{{ old('lastname') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Matric Number</label>
                        <input type="text" name="matric_no" value="{{ old('matric_no') }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Level</label>
                        <select name="level" class="form-select" required>
                            <option value="">Select level</option>
                            @foreach ([100, 200, 300, 400, 500] as $lvl)
                                <option value="{{ $lvl }}" @selected(old('level') == $lvl)>{{ $lvl }} Level</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Department</label>
                    <input type="text" name="department" value="{{ old('department') }}" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="For SMS alerts">
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label small fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="form-check consent-box mb-3">
                    <input type="checkbox" name="consent" value="1" class="form-check-input" id="consent" required>
                    <label class="form-check-label small" for="consent">
                        I consent to FUTA collecting and processing my academic, engagement,
                        financial, and self-reported wellbeing data for student wellbeing
                        monitoring, in accordance with the Nigeria Data Protection Regulation
                        (NDPR, 2019). Participation is voluntary and I may withdraw at any time.
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Create Account</button>
            </form>

            <p class="text-center mt-4 mb-0 small text-muted">
                Already registered? <a href="{{ route('login') }}" class="fw-semibold" style="color: var(--dsis-primary, #14532d);">Log in</a>
            </p>
        </div>
    </div>
</div>
@endsection