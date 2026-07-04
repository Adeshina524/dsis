<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\RiskScoringService;
use Illuminate\Http\Request;

class RiskScoreController extends Controller
{
    public function index(Request $request)
    {
        $tier = $request->query('tier');

        $students = Student::with(['riskScores' => function ($query) {
            $query->latest('score_date')->limit(1);
        }])->get();

        if ($tier) {
            $students = $students->filter(
                fn ($s) => $s->riskScores->first()?->risk_tier === $tier
            );
        }

        return view('counsellor.risk.index', compact('students', 'tier'));
    }

    public function recomputeAll(RiskScoringService $service)
    {
        $count = $service->scoreAll();

        return back()->with('status', "Re-scored {$count} student(s).");
    }
}