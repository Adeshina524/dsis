@extends('layouts.app')

@section('title', 'Alert Log')

@section('content')
<h3 class="mb-3">Alert Log</h3>

<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Student</th><th>Risk Tier</th><th>Generated</th><th>Email</th><th>SMS</th></tr>
    </thead>
    <tbody>
        @foreach ($alerts as $alert)
            <tr>
                <td>{{ $alert->student->matric_no }} — {{ $alert->student->fullName() }}</td>
                <td class="text-capitalize">{{ $alert->risk_tier }}</td>
                <td>{{ $alert->generated_at->format('d M Y H:i') }}</td>
                <td><span class="badge bg-{{ $alert->email_status === 'sent' ? 'success' : 'danger' }}">{{ $alert->email_status }}</span></td>
                <td><span class="badge bg-{{ $alert->sms_status === 'sent' ? 'success' : 'danger' }}">{{ $alert->sms_status }}</span></td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection