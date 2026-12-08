<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily backup at 2 AM
Schedule::command('backup:database')->dailyAt('02:00')->appendOutputTo(storage_path('logs/backup.log'));

// Weekly backup verification on Sundays at 3 AM
Schedule::command('backup:verify')->weeklyOn(0, '03:00')->appendOutputTo(storage_path('logs/backup.log'));
