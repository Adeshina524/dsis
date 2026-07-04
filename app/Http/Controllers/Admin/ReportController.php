<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiskScore;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Get only each student's most recent risk score
        $latestScoreIds = DB::table('risk_scores')
            ->selectRaw('MAX(score_id) as score_id')
            ->groupBy('student_id')
            ->pluck('score_id');

        $latestScores = RiskScore::with('student')
            ->whereIn('score_id', $latestScoreIds)
            ->get();

        $tierCounts = [
            'low' => $latestScores->where('risk_tier', 'low')->count(),
            'moderate' => $latestScores->where('risk_tier', 'moderate')->count(),
            'high' => $latestScores->where('risk_tier', 'high')->count(),
        ];

        $totalStudents = Student::count();
        $unscored = $totalStudents - $latestScores->count();

        $byDepartment = Student::select('department')
            ->selectRaw('count(*) as total')
            ->groupBy('department')
            ->orderByDesc('total')
            ->get();

        $flagged = $latestScores
            ->whereIn('risk_tier', ['moderate', 'high'])
            ->sortByDesc('risk_value');

        return view('admin.reports.index', compact(
            'totalStudents', 'unscored', 'tierCounts', 'byDepartment', 'flagged'
        ));
    }
}