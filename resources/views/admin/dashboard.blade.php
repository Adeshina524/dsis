@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h3 class="mb-4">Administrator Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h2 class="mb-0">{{ $totalStudents }}</h2>
                <small class="text-muted">Total Students</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card text-center border-danger h-100">
            <div class="card-body">
                <h2 class="mb-0 text-danger">{{ $flaggedCount }}</h2>
                <small class="text-muted">Currently Flagged</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h2 class="mb-0">{{ $totalUsers }}</h2>
                <small class="text-muted">Staff Accounts</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('admin.reports.index') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-1">Wellbeing Report</h6>
                    <small class="text-muted">Institution-wide risk breakdown</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-1">Manage Users</h6>
                    <small class="text-muted">Counsellor &amp; admin accounts</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('admin.academic.index') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-1">Academic Records</h6>
                    <small class="text-muted">GPA, attendance, probation</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('admin.lms.index') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-1">LMS Engagement</h6>
                    <small class="text-muted">Logins, submissions, activity</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('admin.financial.index') }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-1">Financial Records</h6>
                    <small class="text-muted">Fee status, bursary, deferrals</small>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection