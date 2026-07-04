<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LmsEngagement;
use App\Models\Student;
use Illuminate\Http\Request;

class LmsEngagementController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('lastname')->get();
        $records = LmsEngagement::with('student')->latest()->take(20)->get();

        return view('admin.lms.index', compact('students', 'records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,student_id'],
            'week_start' => ['required', 'date'],
            'logins' => ['required', 'integer', 'min:0'],
            'resources_accessed' => ['required', 'integer', 'min:0'],
            'assignments_submitted' => ['required', 'integer', 'min:0'],
            'late_submissions' => ['required', 'integer', 'min:0'],
            'forum_posts' => ['required', 'integer', 'min:0'],
        ]);

        $validated['extracted_at'] = now();

        LmsEngagement::create($validated);

        return back()->with('status', 'LMS engagement record saved.');
    }
}