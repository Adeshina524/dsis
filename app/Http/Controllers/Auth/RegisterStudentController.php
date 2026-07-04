<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterStudentController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matric_no' => ['required', 'string', 'max:30', 'unique:students,matric_no'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:150'],
            'level' => ['required', 'integer', 'in:100,200,300,400,500'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consent' => ['accepted'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['firstname'].' '.$validated['lastname'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'role' => 'student',
                'department' => $validated['department'],
                'is_active' => true,
            ]);

            Student::create([
                'user_id' => $user->id,
                'matric_no' => $validated['matric_no'],
                'firstname' => $validated['firstname'],
                'lastname' => $validated['lastname'],
                'department' => $validated['department'],
                'level' => $validated['level'],
                'enrolment_date' => now(),
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('student.dashboard');
    }
}