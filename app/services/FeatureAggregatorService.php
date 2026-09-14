<?php

namespace App\Services;

use App\Models\Student;

class FeatureAggregatorService
{
    public function build(Student $student): array
    {
        $wellbeing  = $student->wellbeingRecords()->latest('survey_date')->first();
        $academic   = $student->academicRecords()->latest('extracted_at')->first();
        $financial  = $student->financialRecords()->latest('extracted_at')->first();
        $lms        = $student->lmsEngagement()->get();

        $totalSubmitted = $lms->sum('assignments_submitted');
        $totalLate      = $lms->sum('late_submissions');

        // ── Derive PSS-10 score from psychological subscale ──────────────────
        // psychological_score is on 1–5. Convert to approximate 0–40 PSS range.
        // PSS max = 40, our subscale max = 5 → multiply by 8.
        $psychScore     = $wellbeing->psychological_score ?? 3.0;
        $pssScore       = round((5 - $psychScore) * 10, 2);       // 5 (good) → 0, 1 (bad) → 40

        $agitationScore = $wellbeing->agitation_score ?? 3.0;
        $dassScore      = round((5 - $agitationScore) * 10.5, 2); // 5 (good) → 0, 1 (bad) → 42

        // ── Academic mean: average of academic subscale (1–5) ────────────────
        $acadMean    = $wellbeing->academic_score ?? 3.0;

        // ── GPA encoded: 1–5 scale ────────────────────────────────────────────
        $gpaEncoded = match (true) {
            $academic === null                    => 3,
            $academic->gpa_current < 1.5          => 1,
            $academic->gpa_current < 2.5          => 2,
            $academic->gpa_current < 3.5          => 3,
            $academic->gpa_current < 4.5          => 4,
            default                               => 5,
        };

        // ── Financial encoded: 1–5 scale ──────────────────────────────────────
        $finEncoded = match ($financial->fee_status ?? null) {
            'outstanding' => 1,
            'partial'     => 2,
            'paid'        => 5,
            default       => 3,
        };

        // ── Sleep encoded: 3 (neutral default, no sleep data source yet) ──────
        $sleepEncoded = 3;

        return [
            // Academic
            'gpa_current'        => $academic->gpa_current ?? null,
            'gpa_cumulative'     => $academic->gpa_cumulative ?? null,
            'attendance_pct'     => $academic->attendance_pct ?? null,
            'carryover_count'    => $academic->carryover_count ?? 0,
            'on_probation'       => $academic->on_probation ?? false,

            // LMS engagement
            'logins_per_week'    => $lms->isNotEmpty() ? round($lms->avg('logins'), 2) : null,
            'resources_accessed' => $lms->isNotEmpty() ? round($lms->avg('resources_accessed'), 2) : null,
            'assignments_late_pct' => $totalSubmitted > 0
                ? round(($totalLate / $totalSubmitted) * 100, 2) : 0,
            'forum_posts'        => $lms->sum('forum_posts'),

            // Wellbeing survey subscales
            'academic_subscale'     => $wellbeing->academic_score ?? null,
            'psychological_subscale'=> $wellbeing->psychological_score ?? null,
            'financial_subscale'    => $wellbeing->financial_score ?? null,
            'social_subscale'       => $wellbeing->social_score ?? null,
            'physical_subscale'     => $wellbeing->physical_score ?? null,
            'composite_wellbeing'   => $wellbeing->composite_score ?? null,

            // Financial
            'fee_status_encoded'    => match ($financial->fee_status ?? null) {
                'paid'        => 2,
                'partial'     => 1,
                'outstanding' => 0,
                default       => null,
            },
            'bursary_awarded'       => $financial->bursary_status ?? false,
            'outstanding_obligations' => $student->financialRecords()
                ->where('fee_status', 'outstanding')->count(),
            'fee_deferral_count'    => $financial->deferral_count ?? 0,

            // Counsellor
            'prior_referrals'       => $student->counsellorCases()->count(),
            'counsellor_risk_rating'=> $student->counsellorCases()
                ->latest('open_date')->first()?->counsellor_risk_rating ?? 0,
            'open_case_flag'        => $student->counsellorCases()
                ->where('status', '!=', 'closed')->exists(),

            // Demographic
            'level_of_study'        => $student->level,

            // ── RF model features ─────────────────────────────────────────────
            'pss_score'             => $pssScore,
            'dass_score'            => $dassScore,
            'acad_mean'             => $acadMean,
            'gpa_encoded'           => $gpaEncoded,
            'financial_encoded'     => $finEncoded,
            'sleep_encoded'         => $sleepEncoded,
        ];
    }
}