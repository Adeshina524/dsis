<?php

namespace App\Console\Commands;

use App\Services\RiskScoringService;
use Illuminate\Console\Command;

class ScoreAllStudents extends Command
{
    /**
     * php artisan dsis:score-students
     * Runs the rule engine across every student and dispatches alerts
     * for anyone newly classified as Moderate or High risk.
     */
    protected $signature = 'dsis:score-students';

    protected $description = 'Re-score every student against the rule-based risk engine and dispatch alerts';

    public function handle(RiskScoringService $service): int
    {
        $this->info('Starting batch risk scoring...');

        $start = now();
        $count = $service->scoreAll();
        $seconds = $start->diffInSeconds(now());

        $this->info("Scored {$count} student(s) in {$seconds} second(s).");

        return self::SUCCESS;
    }
}
