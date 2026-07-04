@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Counsellor &amp; Admin Accounts</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ New Account</a>
</div>

<div class="table-responsive-wrap">
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Department</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td class="text-capitalize">{{ $user->role }}</td>
                <td>{{ $user->department ?? '—' }}</td>
                <td>
                    @if ($user->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route($user->is_active ? 'admin.users.deactivate' : 'admin.users.reactivate', $user) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">
                            {{ $user->is_active ? 'Deactivate' : 'Reactivate' }}
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>

{{ $users->links() }}
@endsection