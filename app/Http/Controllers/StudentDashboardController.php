<?php

namespace App\Http\Controllers;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        $records = $student?->wellbeingRecords()->orderBy('survey_date')->get();
        $latest = $records?->last();

        $latestRisk = $student?->riskScores()->latest('score_id')->first();
        $recommendations = $this->recommendationsFor($latestRisk?->risk_tier);

        return view('student.dashboard', compact('student', 'latest', 'records', 'latestRisk', 'recommendations'));
    }

    private function recommendationsFor(?string $tier): array
    {
        return match ($tier) {
            'high' => [
                "Reach out to the Student Counselling Unit this week for a confidential check-in.",
                "If things feel urgent, don't wait to speak to a counsellor, a trusted person, or campus health services right away.",
                "Consider talking to your course adviser about temporary academic support if coursework feels unmanageable.",
            ],
            'moderate' => [
                "A short conversation with a counsellor can help before things feel more overwhelming, sessions are confidential.",
                "Try to protect a few hours a week for rest and activities outside coursework.",
                "If finances are a source of stress, the Bursary/Financial Aid office may have support options worth asking about.",
            ],
            default => [
                "Keep up whatever's been working for you and regular check-ins help catch changes early.",
                "The Counselling Unit is open to any student, not just those flagged at risk, if you ever want to talk something through.",
            ],
        };
    }
}