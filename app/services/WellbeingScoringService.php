<?php

namespace App\Services;

class WellbeingScoringService
{
    /**
     * Scores the survey and returns all subscale + composite values.
     *
     * Psychological and agitation are both psychological constructs — they
     * are scored independently then averaged into a single psychological_score
     * before the weighted composite is calculated.
     *
     * Reverse-coded items: score = 6 - raw (on a 1–5 scale, this flips the
     * direction so that higher always means better wellbeing).
     */
    public function score(array $responses): array
    {
        $subscales = config('wishes.subscales');
        $weights   = config('wishes.weights');

        $raw = [];

        foreach ($subscales as $key => $subscale) {
            $values = [];

            foreach ($subscale['items'] as $item) {
                $value    = (int) ($responses[$item['key']] ?? 3);
                $values[] = $item['reverse'] ? (6 - $value) : $value;
            }

            $raw[$key] = count($values) > 0
                ? round(array_sum($values) / count($values), 2)
                : 3.00;
        }

        // Merge psychological + agitation into one psychological score
        $psychScore = round(($raw['psychological'] + $raw['agitation']) / 2, 2);

        $subscaleScores = [
            'psychological_score' => $psychScore,
            'agitation_score'      => $raw['agitation'],
            'academic_score'      => $raw['academic'],
            'financial_score'     => $raw['financial'],
            'physical_score'      => $raw['physical'],
            'social_score'        => $raw['social'],
        ];

        // Weighted composite
        $composite =
            ($psychScore            * $weights['psychological']) +
            ($raw['academic']       * $weights['academic'])      +
            ($raw['financial']      * $weights['financial'])     +
            ($raw['physical']       * $weights['physical'])      +
            ($raw['social']         * $weights['social']);

        $subscaleScores['composite_score'] = round($composite, 2);

        return $subscaleScores;
    }
}