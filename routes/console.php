<?php

use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('users:suspend-inactive')->daily();
Schedule::command('charging:simulate')->everyFiveSeconds();
Schedule::command('reservations:process-no-shows')->everyMinute();
Schedule::command('reservations:send-reminders')->everyMinute();
