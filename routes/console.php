<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every morning: turn upcoming / overdue due dates into notifications
Schedule::command('qms:measure-objectives')->dailyAt('07:15')->timezone('Europe/Istanbul')->withoutOverlapping();
Schedule::command('qms:scan-due-dates')->dailyAt('07:30')->timezone('Europe/Istanbul')->withoutOverlapping();

// Background AI runs whose worker disappeared (restart, crash) end as failures instead of "running" forever
Schedule::command('ai:close-lost-runs')->everyMinute()->withoutOverlapping();

// Stored AI request texts are kept only for the retention period
Schedule::command('ai:purge-prompts')->dailyAt('03:30')->timezone('Europe/Istanbul')->withoutOverlapping();
