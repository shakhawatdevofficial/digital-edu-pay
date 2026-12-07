<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('subscriptions:expire')->daily();

\Illuminate\Support\Facades\Schedule::command('subscriptions:check-expiry')->dailyAt('00:00');
\Illuminate\Support\Facades\Schedule::command('fees:generate-monthly')->monthlyOn(1, '00:05');
