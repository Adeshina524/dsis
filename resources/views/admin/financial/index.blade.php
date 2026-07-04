@extends('layouts.app')

@section('title', 'Financial Records')

@section('content')
<h3 class="mb-3">Financial Records</h3>

<div class="card mb-4">
    <div class="card-body">
        <h6 class="card-title">Add Record</h6>
        <form method="POST" action="{{ route('admin.financial.store') }}">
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
                    <label class="form-label">Fee Status</label>
                    <select name="fee_status" class="form-select" required>
                        <option value="paid">Paid</option>
                        <option value="partial">Partial</option>
                        <option value="outstanding">Outstanding</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Outstanding (₦)</label>
                    <input type="number" step="0.01" name="outstanding_amount" class="form-control" value="0" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Deferral Count</label>
                    <input type="number" name="deferral_count" class="form-control" value="0" required>
                </div>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="bursary_status" value="1" class="form-check-input" id="bursary_status">
                <label class="form-check-label" for="bursary_status">Receiving Bursary</label>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<h6>Recent Records</h6>
<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Student</th><th>Semester</th><th>Fee Status</th><th>Outstanding</th><th>Bursary</th><th>Deferrals</th></tr>
    </thead>
    <tbody>
        @foreach ($records as $r)
            <tr>
                <td>{{ $r->student->matric_no }} — {{ $r->student->fullName() }}</td>
                <td>{{ $r->semester }}</td>
                <td class="text-capitalize">{{ $r->fee_status }}</td>
                <td>₦{{ number_format($r->outstanding_amount, 2) }}</td>
                <td>{{ $r->bursary_status ? 'Yes' : 'No' }}</td>
                <td>{{ $r->deferral_count }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection