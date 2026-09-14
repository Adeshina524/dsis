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
        return view('admin.reports.index', $this->reportData());
    }

    public function printView()
    {
        return view('admin.reports.print', $this->reportData());
    }

    public function exportCsv()
    {
        $data = $this->reportData();

        $filename = 'wellbeing_report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Matric No', 'Name', 'Department', 'Level', 'Risk Tier', 'Risk Value', 'Score Date']);

            foreach ($data['flagged'] as $score) {
                fputcsv($handle, [
                    $score->student->matric_no,
                    $score->student->fullName(),
                    $score->student->department,
                    $score->student->level,
                    ucfirst($score->risk_tier),
                    $score->risk_value,
                    $score->score_date->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function reportData(): array
    {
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

        return compact('totalStudents', 'unscored', 'tierCounts', 'byDepartment', 'flagged');
    }
}