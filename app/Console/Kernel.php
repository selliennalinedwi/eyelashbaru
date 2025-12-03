<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send pending warnings every 5 minutes
        $schedule->command('warnings:send')
            ->everyFiveMinutes()
            ->withoutOverlapping();

        // Or you can use other intervals
        // $schedule->command('warnings:send')->hourly();
        // $schedule->command('warnings:send')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
