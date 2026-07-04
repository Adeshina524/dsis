@extends('layouts.app')

@section('title', 'LMS Engagement')

@section('content')
<h3 class="mb-3">LMS Engagement</h3>

<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Add Weekly Record</h6>
        <form method="POST" action="{{ route('admin.lms.store') }}">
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
                    <label class="form-label">Week Starting</label>
                    <input type="date" name="week_start" class="form-control" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Logins</label>
                    <input type="number" name="logins" class="form-control" value="0" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Resources Accessed</label>
                    <input type="number" name="resources_accessed" class="form-control" value="0" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Assignments Submitted</label>
                    <input type="number" name="assignments_submitted" class="form-control" value="0" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Late Submissions</label>
                    <input type="number" name="late_submissions" class="form-control" value="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Forum Posts</label>
                    <input type="number" name="forum_posts" class="form-control" value="0" required>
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
        <tr><th>Student</th><th>Week</th><th>Logins</th><th>Resources</th><th>Submitted</th><th>Late</th><th>Forum</th></tr>
    </thead>
    <tbody>
        @foreach ($records as $r)
            <tr>
                <td>{{ $r->student->matric_no }} — {{ $r->student->fullName() }}</td>
                <td>{{ $r->week_start->format('d M Y') }}</td>
                <td>{{ $r->logins }}</td>
                <td>{{ $r->resources_accessed }}</td>
                <td>{{ $r->assignments_submitted }}</td>
                <td>{{ $r->late_submissions }}</td>
                <td>{{ $r->forum_posts }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection