<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:update-status-sesi')
    // ->everyMinute()
    // ->between('05:00', '22:00')
    ->timezone('Asia/Jakarta');

Schedule::command('jadwal:generate')
    ->dailyAt('05:00')
    ->timezone('Asia/Jakarta');
