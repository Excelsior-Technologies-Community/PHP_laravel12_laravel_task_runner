<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Run task runner every minute for high priority tasks
        $schedule->command('task-runner:run --priority=high --limit=5')
                 ->everyMinute()
                 ->withoutOverlapping();
        
        // Run medium priority tasks every 5 minutes
        $schedule->command('task-runner:run --priority=medium --limit=10')
                 ->everyFiveMinutes()
                 ->withoutOverlapping();
        
        // Clean up old completed tasks daily
        $schedule->command('tasks:cleanup')
                 ->daily();
        
        // Generate task reports daily
        $schedule->command('tasks:report')
                 ->dailyAt('23:59');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
