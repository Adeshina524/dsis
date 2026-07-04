<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\RiskScore;
use App\Models\Student;

class RiskScoringService
{
    public function __construct(
        protected FeatureAggregatorService $aggregator,
        protected RuleEngineService $ruleEngine,
        protected AlertDispatchService $alertDispatcher,
    ) {}

    public function scoreStudent(Student $student): RiskScore
    {
        $features = $this->aggregator->build($student);
        $result = $this->ruleEngine->evaluate($features);

        $tier = $result['tier'];

        $riskValue = match ($tier) {
            'low' => 0.15,
            'moderate' => 0.50,
            'high' => 0.85,
        };

        $score = RiskScore::create([
            'student_id' => $student->student_id,
            'score_date' => now(),
            'risk_value' => $riskValue,
            'risk_tier' => $tier,
            'rule_tier' => $tier,
            'rf_tier' => null,
            'model_version' => 'rule-engine-v1',
        ]);

        if (in_array($tier, ['moderate', 'high'])) {
            $alert = Alert::create([
                'student_id' => $student->student_id,
                'counsellor_id' => null,
                'generated_at' => now(),
                'risk_tier' => $tier,
                'sms_status' => 'pending',
                'email_status' => 'pending',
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
}