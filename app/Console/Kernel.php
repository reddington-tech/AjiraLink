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
        // Process job matches every hour
        $schedule->command('queue:work --daemon --once')->hourly();

        // Clean up old activity logs (keep 90 days)
        $schedule->command('tinker')
            ->everyThirtyMinutes()
            ->runInBackground();

        // Generate analytics reports
        $schedule->command('reports:generate')
            ->dailyAt('02:00')
            ->runInBackground();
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
