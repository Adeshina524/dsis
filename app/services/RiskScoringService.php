<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\RiskScore;
use App\Models\Student;

class RiskScoringService
{
    public function __construct(
        protected FeatureAggregatorService $aggregator,
        protected RuleEngineService        $ruleEngine,
        protected RandomForestService      $randomForest,
        protected AlertDispatchService     $alertDispatcher,
    ) {}

    public function scoreStudent(Student $student): RiskScore
    {
        $features = $this->aggregator->build($student);

        // ── Rule engine (always runs; safely defaults on missing data) ────────
        $ruleResult = $this->ruleEngine->evaluate($features);
        $ruleTier   = $ruleResult['tier'];

        // ── Random Forest (only runs if the student has an actual survey) ─────
        $hasSurvey = $student->wellbeingRecords()->exists();

        $rfTier  = null;
        $rfProba = null;

        if ($hasSurvey) {
            $rfFeatures = [
                'pss_score'  => $features['pss_score']  ?? 20,
                'dass_score' => $features['dass_score'] ?? 14,
                'acad_mean'  => $features['acad_mean']  ?? 3,
                'gpa'        => $features['gpa_encoded'] ?? 3,
                'financial'  => $features['financial_encoded'] ?? 3,
                'sleep'      => $features['sleep_encoded'] ?? 3,
            ];

            $rfTier  = $this->randomForest->predict($rfFeatures);
            $rfProba = $this->randomForest->predictProba($rfFeatures);
        }

        // ── Ensemble integration ────────────────────────────────────────────
        $finalTier = $this->ensemble($ruleTier, $rfTier);

        $riskValue = $rfProba
            ? round($rfProba[$finalTier] ?? 0.5, 4)
            : match ($finalTier) {
                'high'     => 0.85,
                'moderate' => 0.50,
                default    => 0.15,
            };

        $modelVersion = $hasSurvey && $this->randomForest->isLoaded()
            ? 'ensemble-v1'
            : 'rule-engine-v1';

        $score = RiskScore::create([
            'student_id'       => $student->student_id,
            'score_date'       => now(),
            'risk_value'       => $riskValue,
            'risk_tier'        => $finalTier,
            'rule_tier'        => $ruleTier,
            'rf_tier'          => $rfTier,
            'triggered_rules'  => $ruleResult['triggered_rules'] ?? [],
            'model_version'    => $modelVersion,
        ]);

        if (in_array($finalTier, ['moderate', 'high'])) {
            $alert = Alert::create([
                'student_id'    => $student->student_id,
                'counsellor_id' => null,
                'generated_at'  => now(),
                'risk_tier'     => $finalTier,
                'sms_status'    => 'pending',
                'email_status'  => 'pending',
            ]);

            $this->alertDispatcher->dispatch($alert);
        }

        return $score;
    }

    public function scoreAll(): int
    {
        $count = 0;

        Student::all()->each(function (Student $student) use (&$count) {
            $this->scoreStudent($student);
            $count++;
        });

        return $count;
    }

    private function ensemble(?string $ruleTier, ?string $rfTier): string
    {
        $tiers = array_filter([$ruleTier, $rfTier]);

        if (in_array('high', $tiers))     return 'high';
        if (in_array('moderate', $tiers)) return 'moderate';
        return 'low';
    }
}