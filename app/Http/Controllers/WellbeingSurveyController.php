<?php

namespace App\Http\Controllers;

use App\Models\WellbeingRecord;
use App\Services\WellbeingScoringService;
use Illuminate\Http\Request;

class WellbeingSurveyController extends Controller
{
    public function show()
    {
        $subscales = config('wishes.subscales');

        return view('student.survey', compact('subscales'));
    }

    public function store(Request $request, WellbeingScoringService $scorer)
    {
        $subscales = config('wishes.subscales');

        $rules = [];
        foreach ($subscales as $subscale) {
            foreach ($subscale['items'] as $item) {
                $rules[$item['key']] = ['required', 'integer', 'between:1,5'];
            }
        }

        $responses = $request->validate($rules);

        $scores = $scorer->score($responses);

        $student = auth()->user()->student;

        WellbeingRecord::create([
            'student_id' => $student->student_id,
            'survey_date' => now(),
            'raw_responses' => $responses,
            ...$scores,
        ]);

        return redirect()
            ->route('student.dashboard')
            ->with('status', 'Thank you — your wellbeing survey has been submitted.');
    }
}