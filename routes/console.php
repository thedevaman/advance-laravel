<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::command('app:sync-biometric-attendance')      
    ->everyMinute()
     ->before(fn () => logger('Scheduler triggered'))
    ->after(fn () => logger('Scheduler finished'))
    ->withoutOverlapping();