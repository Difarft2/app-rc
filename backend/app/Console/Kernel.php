<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Console\Scheduling\Schedule;

class Kernel extends ConsoleKernel
{
    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('app:update-status-sesi')
            // ->everyMinute()
            // ->between('05:00', '22:00')
            ->timezone('Asia/Jakarta');

        $schedule->command('jadwal:generate')
            // ->dailyAt('05:00')
            ->everyMinute()
            ->timezone('Asia/Jakarta');
    }
}
