<?php

namespace App\Services;

class RuleEngineService
{
    /**
     * Evaluates a feature vector against Chapter 3, Table 3.7's production
     * rules. Returns the triggered tier plus which specific rule(s) fired —
     * keeping that list is what makes the classification explainable
     * (your NFR on transparency), not just a black-box tier.
     *
     * Missing data defaults to the "safe" (non-flagging) value, so a
     * student with no records yet doesn't get incorrectly flagged.
     */
    public function evaluate(array $f): array
    {
        $triggered = [];

        // --- HIGH RISK ---
        if (($f['psychological_subscale'] ?? 5) <= 2.0 && ($f['prior_referrals'] ?? 0) >= 2) {
            $triggered[] = 'R-H01';
        }
        if (($f['open_case_flag'] ?? false) && (int) ($f['counsellor_risk_rating'] ?? 0) === 3) {
            $triggered[] = 'R-H02';
        }
        if (($f['gpa_current'] ?? 5) <= 1.0 && ($f['fee_status_encoded'] ?? 2) === 0 && ($f['psychological_subscale'] ?? 5) <= 2.5) {
            $triggered[] = 'R-H03';
        }
        if (($f['attendance_pct'] ?? 100) <= 30 && ($f['assignments_late_pct'] ?? 0) >= 80 && ($f['logins_per_week'] ?? 99) <= 1) {
            $triggered[] = 'R-H04';
        }
        if (($f['pss_score'] ?? 0) >= 27 || ($f['dass_score'] ?? 0) >= 26) {
            $triggered[] = 'R-H05';
        }

        if (! empty($triggered)) {
            return ['tier' => 'high', 'triggered_rules' => $triggered];
        }

        // --- MODERATE RISK ---
        if (($f['psychological_subscale'] ?? 5) <= 2.5 && ($f['gpa_current'] ?? 5) <= 2.0) {
            $triggered[] = 'R-M01';
        }
        if (($f['fee_status_encoded'] ?? 2) === 0 && ($f['outstanding_obligations'] ?? 0) >= 2) {
            $triggered[] = 'R-M02';
        }
        if (($f['logins_per_week'] ?? 99) <= 2 && ($f['assignments_late_pct'] ?? 0) >= 50 && ($f['attendance_pct'] ?? 100) <= 60) {
            $triggered[] = 'R-M03';
        }
        if (($f['social_subscale'] ?? 5) <= 2.0 && ($f['psychological_subscale'] ?? 5) <= 2.5) {
            $triggered[] = 'R-M04';
        }
        if (($f['carryover_count'] ?? 0) >= 4 && ($f['on_probation'] ?? false)) {
            $triggered[] = 'R-M05';
        }

        if (! empty($triggered)) {
            return ['tier' => 'moderate', 'triggered_rules' => $triggered];
        }

        // --- LOW RISK (default, R-L01) ---
        return ['tier' => 'low', 'triggered_rules' => ['R-L01']];
    }
}