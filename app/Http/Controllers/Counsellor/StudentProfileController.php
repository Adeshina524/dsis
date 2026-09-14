<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentProfileController extends Controller
{
    public function show(Student $student)
    {
        $student->load('assignedCounsellor');

        $wellbeingRecords = $student->wellbeingRecords()->orderBy('survey_date')->get();
        $latestWellbeing  = $wellbeingRecords->last();

        $academicRecords  = $student->academicRecords()->latest('extracted_at')->take(5)->get();
        $lmsRecords       = $student->lmsEngagement()->latest('week_start')->take(8)->get();
        $financialRecords = $student->financialRecords()->latest('extracted_at')->take(5)->get();

        $riskHistory = $student->riskScores()->latest('score_id')->take(10)->get();
        $latestRisk  = $riskHistory->first();

        $cases = $student->counsellorCases()->with('counsellor')->latest('open_date')->get();

        return view('counsellor.students.show', compact(
            'student', 'wellbeingRecords', 'latestWellbeing',
            'academicRecords', 'lmsRecords', 'financialRecords',
            'riskHistory', 'latestRisk', 'cases'
        ));
    }
}