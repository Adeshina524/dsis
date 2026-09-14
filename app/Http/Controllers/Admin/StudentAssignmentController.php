<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentAssignmentController extends Controller
{
    public function index()
    {
        $students = Student::with('assignedCounsellor')->orderBy('lastname')->get();
        $counsellors = User::where('role', 'counsellor')->where('is_active', true)->orderBy('name')->get();

        return view('admin.assignments.index', compact('students', 'counsellors'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'assigned_counsellor_id' => ['nullable', 'exists:users,id'],
        ]);

        $student->update($validated);

        return back()->with('status', "Assignment updated for {$student->fullName()}.");
    }
}
