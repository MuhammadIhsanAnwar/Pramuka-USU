<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('heregistration:deactivate-overdue')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('forms:deactivate-expired')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('attendance:mark-expired-absences')
    ->everyMinute()
    ->withoutOverlapping();
