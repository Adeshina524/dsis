<?php

namespace App\Http\Controllers;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        $records = $student?->wellbeingRecords()->orderBy('survey_date')->get();
        $latest = $records?->last();

        return view('student.dashboard', compact('student', 'latest', 'records'));
    }
}