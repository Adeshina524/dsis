@extends('layouts.app')

@section('title', 'New Student')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title mb-3">Create Student Account</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.students.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">First Name</label>
                            <input type="text" name="firstname" value="{{ old('firstname') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Last Name</label>
                            <input type="text" name="lastname" value="{{ old('lastname') }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Matric Number</label>
                        <input type="text" name="matric_no" value="{{ old('matric_no') }}" class="form-control" placeholder="e.g. CSC/20/2345" required>
                        <div class="form-text">Format: DEPT/YY/NUMBER — this becomes the student's login username.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label small text-muted">Department</label>
                            <input type="text" name="department" value="{{ old('department') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted">Level</label>
                            <select name="level" class="form-select" required>
                                <option value="">Select</option>
                                @foreach ([100, 200, 300, 400, 500] as $lvl)
                                    <option value="{{ $lvl }}" @selected(old('level') == $lvl)>{{ $lvl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Phone (optional)</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Email (optional)</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                        </div>
                    </div>

                    <p class="text-muted small">The student's password will automatically be their surname, in lowercase.</p>

                    <button type="submit" class="btn btn-primary w-100">Create Account</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection