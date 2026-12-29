<?php

declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Reminders: hourly, no overlap, run in a single process
        $schedule->command('reminders:send')
            ->hourly()
            ->withoutOverlapping()
            ->onOneServer();

        // Keep semantic index fresh as a background, invisible task (Zero UI)
        $schedule->command('embeddings:reindex')
            ->hourly()
            ->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
