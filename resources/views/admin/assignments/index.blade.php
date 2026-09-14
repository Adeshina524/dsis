@extends('layouts.app')

@section('title', 'Assign Counsellors')

@section('content')
<h3 class="mb-3">Assign Counsellors to Students</h3>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Student</th><th>Department</th><th>Current Assignment</th><th style="width: 320px;">Assign / Reassign</th></tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->matric_no }} — {{ $student->fullName() }}</td>
                <td>{{ $student->department }}</td>
                <td>
                    @if ($student->assignedCounsellor)
                        <span class="badge bg-success">{{ $student->assignedCounsellor->name }}</span>
                    @else
                        <span class="text-muted small">Unassigned</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.assignments.update', $student) }}" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="assigned_counsellor_id" class="form-select form-select-sm">
                            <option value="">— Unassigned —</option>
                            @foreach ($counsellors as $c)
                                <option value="{{ $c->id }}" @selected($student->assigned_counsellor_id === $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-outline-primary text-nowrap" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection