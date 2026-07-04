@extends('layouts.app')

@section('title', 'Academic Records')

@section('content')
<h3 class="mb-3">Academic Records</h3>

<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Add Record</h6>
        <form method="POST" action="{{ route('admin.academic.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select student</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->student_id }}">{{ $s->matric_no }} — {{ $s->fullName() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Semester</label>
                    <input type="text" name="semester" class="form-control" placeholder="2025/2026 1st" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">GPA (current)</label>
                    <input type="number" step="0.01" name="gpa_current" class="form-control" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">GPA (cumulative)</label>
                    <input type="number" step="0.01" name="gpa_cumulative" class="form-control" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Attendance %</label>
                    <input type="number" step="0.01" name="attendance_pct" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Units Registered</label>
                    <input type="number" name="units_registered" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Carryover Count</label>
                    <input type="number" name="carryover_count" value="0" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="on_probation" value="1" class="form-check-input" id="on_probation">
                        <label class="form-check-label" for="on_probation">On Probation</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<h6>Recent Records</h6>
<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Student</th><th>Semester</th><th>GPA (cur)</th><th>GPA (cum)</th><th>Attendance</th><th>Probation</th></tr>
    </thead>
    <tbody>
        @foreach ($records as $r)
            <tr>
                <td>{{ $r->student->matric_no }} — {{ $r->student->fullName() }}</td>
                <td>{{ $r->semester }}</td>
                <td>{{ $r->gpa_current }}</td>
                <td>{{ $r->gpa_cumulative }}</td>
                <td>{{ $r->attendance_pct }}%</td>
                <td>{{ $r->on_probation ? 'Yes' : 'No' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection