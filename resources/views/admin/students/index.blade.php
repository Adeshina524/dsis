@extends('layouts.app')

@section('title', 'Manage Students')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Manage Students</h3>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">+ New Student</a>
</div>

<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Matric No</th><th>Name</th><th>Department</th><th>Level</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->matric_no }}</td>
                <td>{{ $student->fullName() }}</td>
                <td>{{ $student->department }}</td>
                <td>{{ $student->level }}</td>
                <td>
                    @if ($student->user?->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>

{{ $students->links() }}
@endsection