<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('dsis:score-students')
    ->weeklyOn(1, '02:00') // every Monday at 2:00 AM
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/dsis-scoring.log'));