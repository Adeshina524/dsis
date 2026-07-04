<?php

namespace App\Services;

use App\Models\Student;

class FeatureAggregatorService
{
    /**
     * Pulls together a student's most recent data from every source into
     * one feature array, matching Chapter 3, Table 3.6.
     */
    public function build(Student $student): array
    {
        $wellbeing = $student->wellbeingRecords()->latest('survey_date')->first();
        $academic = $student->academicRecords()->latest('extracted_at')->first();
        $financial = $student->financialRecords()->latest('extracted_at')->first();
        $lms = $student->lmsEngagement()->get();

        $totalSubmitted = $lms->sum('assignments_submitted');
        $totalLate = $lms->sum('late_submissions');

        return [
            // Academic
            'gpa_current' => $academic->gpa_current ?? null,
            'gpa_cumulative' => $academic->gpa_cumulative ?? null,
            'attendance_pct' => $academic->attendance_pct ?? null,
            'carryover_count' => $academic->carryover_count ?? 0,
            'on_probation' => $academic->on_probation ?? false,

            // LMS engagement
            'logins_per_week' => $lms->isNotEmpty() ? round($lms->avg('logins'), 2) : null,
            'resources_accessed' => $lms->isNotEmpty() ? round($lms->avg('resources_accessed'), 2) : null,
            'assignments_late_pct' => $totalSubmitted > 0 ? round(($totalLate / $totalSubmitted) * 100, 2) : 0,
            'forum_posts' => $lms->sum('forum_posts'),

            // Wellbeing survey
            'academic_subscale' => $wellbeing->academic_score ?? null,
            'psychological_subscale' => $wellbeing->psychological_score ?? null,
            'financial_subscale' => $wellbeing->financial_score ?? null,
            'social_subscale' => $wellbeing->social_score ?? null,
            'physical_subscale' => $wellbeing->physical_score ?? null,
            'composite_wellbeing' => $wellbeing->composite_score ?? null,

            // Financial
            'fee_status_encoded' => match ($financial->fee_status ?? null) {
                'paid' => 2,
                'partial' => 1,
                'outstanding' => 0,
                default => null,
            },
            'bursary_awarded' => $financial->bursary_status ?? false,
            'outstanding_obligations' => $student->financialRecords()->where('fee_status', 'outstanding')->count(),
            'fee_deferral_count' => $financial->deferral_count ?? 0,

            // Counsellor
            'prior_referrals' => $student->counsellorCases()->count(),
            'counsellor_risk_rating' => $student->counsellorCases()->latest('open_date')->first()?->counsellor_risk_rating ?? 0,
            'open_case_flag' => $student->counsellorCases()->where('status', '!=', 'closed')->exists(),

            // Demographic
            'level_of_study' => $student->level,
        ];
    }
}