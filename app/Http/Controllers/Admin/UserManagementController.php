<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'student')
            ->orderBy('role')
            ->orderBy('username')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'   => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'role'       => ['required', 'in:counsellor,admin'],
            'department' => ['nullable', 'string', 'max:150'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'       => $validated['username'],
            'username'   => $validated['username'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'role'       => $validated['role'],
            'department' => $validated['department'] ?? null,
            'password'   => Hash::make($validated['password']),
            'is_active'  => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Account created for {$validated['username']}.");
    }

    public function deactivate(User $user)
    {
        $user->update(['is_active' => false]);

        return back()->with('status', "{$user->username} has been deactivated.");
    }

    public function reactivate(User $user)
    {
        $user->update(['is_active' => true]);

        return back()->with('status', "{$user->username} has been reactivated.");
    }
}