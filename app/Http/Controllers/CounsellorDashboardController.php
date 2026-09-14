<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\CounsellorCase;
use App\Models\RiskScore;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class CounsellorDashboardController extends Controller
{
    public function index()
    {
        $latestScoreIds = DB::table('risk_scores')
            ->selectRaw('MAX(score_id) as score_id')
            ->groupBy('student_id')
            ->pluck('score_id');

        $latestScores = RiskScore::whereIn('score_id', $latestScoreIds)->get();

        $highCount     = $latestScores->where('risk_tier', 'high')->count();
        $moderateCount = $latestScores->where('risk_tier', 'moderate')->count();
        $openCases     = CounsellorCase::where('status', '!=', 'closed')->count();
        $recentAlerts  = Alert::with('student')->latest('generated_at')->take(5)->get();

        $myAssignedCount = Student::where('assigned_counsellor_id', auth()->id())->count();

        $myFlaggedAssigned = Student::where('assigned_counsellor_id', auth()->id())
            ->whereHas('riskScores', function ($q) use ($latestScoreIds) {
                $q->whereIn('score_id', $latestScoreIds)->whereIn('risk_tier', ['moderate', 'high']);
            })
            ->with(['riskScores' => fn ($q) => $q->latest('score_id')->limit(1)])
            ->get();

        return view('counsellor.dashboard', compact(
            'highCount', 'moderateCount', 'openCases', 'recentAlerts',
            'myAssignedCount', 'myFlaggedAssigned'
        ));
    }
}
