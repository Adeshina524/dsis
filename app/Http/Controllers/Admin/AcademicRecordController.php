<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class AcademicRecordController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('lastname')->get();
        $records = AcademicRecord::with('student')->latest()->take(20)->get();

        return view('admin.academic.index', compact('students', 'records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,student_id'],
            'semester' => ['required', 'string', 'max:20'],
            'gpa_current' => ['required', 'numeric', 'between:0,5'],
            'gpa_cumulative' => ['required', 'numeric', 'between:0,5'],
            'attendance_pct' => ['required', 'numeric', 'between:0,100'],
            'units_registered' => ['required', 'integer', 'min:0'],
            'carryover_count' => ['required', 'integer', 'min:0'],
        ]);

        $validated['on_probation'] = $request->boolean('on_probation');
        $validated['extracted_at'] = now();

        AcademicRecord::create($validated);

        return back()->with('status', 'Academic record saved.');
    }
}