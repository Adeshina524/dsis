<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAccountController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->orderBy('lastname')->paginate(20);

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matric_no' => [
                'required', 'string', 'max:30',
                'regex:/^[A-Za-z]{2,6}\/\d{2}\/\d{1,6}$/',
                'unique:students,matric_no',
                'unique:users,username',
            ],
            'firstname'  => ['required', 'string', 'max:100'],
            'lastname'   => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:150'],
            'level'      => ['required', 'integer', 'in:100,200,300,400,500'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'email'      => ['nullable', 'email', 'max:255', 'unique:users,email'],
        ], [
            'matric_no.regex' => 'Matric number must be in the format DEPT/YY/NUMBER, e.g. CSC/20/2345.',
        ]);

        $password = strtolower($validated['lastname']);

        $user = User::create([
            'name'       => $validated['firstname'] . ' ' . $validated['lastname'],
            'username'   => $validated['matric_no'],
            'email'      => $validated['email'] ?? null,
            'password'   => Hash::make($password),
            'phone'      => $validated['phone'] ?? null,
            'role'       => 'student',
            'department' => $validated['department'],
            'is_active'  => true,
        ]);

        Student::create([
            'user_id'        => $user->id,
            'matric_no'      => $validated['matric_no'],
            'firstname'      => $validated['firstname'],
            'lastname'       => $validated['lastname'],
            'department'     => $validated['department'],
            'level'          => $validated['level'],
            'enrolment_date' => now(),
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('temp_password', "Account created — Matric No: {$validated['matric_no']}, Password: {$password}");
    }
}