<?php

namespace App\Http\Controllers;

use App\Models\CounsellorCase;
use App\Models\Student;
use Illuminate\Http\Request;

class CounsellorCaseController extends Controller
{
    public function index()
    {
        $cases = CounsellorCase::with(['student', 'counsellor'])
            ->latest('open_date')
            ->get();

        $students = Student::orderBy('lastname')->get();

        return view('counsellor.cases.index', compact('cases', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,student_id'],
            'concern_category' => ['required', 'in:academic,financial,mental_health,personal_social'],
            'counsellor_risk_rating' => ['required', 'integer', 'between:0,3'],
            'intervention_type' => ['nullable', 'string', 'max:150'],
            'action_plan' => ['nullable', 'string'],
        ]);

        $validated['counsellor_id'] = auth()->id();
        $validated['open_date'] = now();
        $validated['status'] = 'open';

        CounsellorCase::create($validated);

        return back()->with('status', 'Case opened.');
    }

    public function update(Request $request, CounsellorCase $case)
    {
        $validated = $request->validate([
            'outcome' => ['nullable', 'string'],
            'status' => ['required', 'in:open,monitoring,closed'],
        ]);

        if ($validated['status'] === 'closed' && $case->status !== 'closed') {
            $validated['close_date'] = now();
        }

        $case->update($validated);

        return back()->with('status', 'Case updated.');
    }
}
