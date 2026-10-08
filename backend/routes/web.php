<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect()->away('/');
});

Route::get('/cron/run/{token}', function ($token) {

    abort_if($token !== env('CRON_TOKEN'), 403);

    Artisan::call('schedule:run');

    return response()->json([
        'success' => true,
        'message' => 'Scheduler executed'
    ]);
});