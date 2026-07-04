<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class FinancialRecordController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('lastname')->get();
        $records = FinancialRecord::with('student')->latest()->take(20)->get();

        return view('admin.financial.index', compact('students', 'records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,student_id'],
            'semester' => ['required', 'string', 'max:20'],
            'fee_status' => ['required', 'in:paid,partial,outstanding'],
            'outstanding_amount' => ['required', 'numeric', 'min:0'],
            'deferral_count' => ['required', 'integer', 'min:0'],
        ]);

        $validated['bursary_status'] = $request->boolean('bursary_status');
        $validated['extracted_at'] = now();

        FinancialRecord::create($validated);

        return back()->with('status', 'Financial record saved.');
    }
}