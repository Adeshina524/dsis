<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\RiskScore;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalUsers = User::where('role', '!=', 'student')->count();

        $latestScoreIds = DB::table('risk_scores')
            ->selectRaw('MAX(score_id) as score_id')
            ->groupBy('student_id')
            ->pluck('score_id');

        $flaggedCount = RiskScore::whereIn('score_id', $latestScoreIds)
            ->whereIn('risk_tier', ['moderate', 'high'])
            ->count();

        return view('admin.dashboard', compact('totalStudents', 'totalUsers', 'flaggedCount'));
    }
}