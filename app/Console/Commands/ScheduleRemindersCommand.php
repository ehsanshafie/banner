<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\RemindDueTasksJob;
use Illuminate\Console\Command;

/**
 * Scheduler entry point: dispatches the due-soon reminder job.
 *
 * Register in Console/Kernel.php:
 *   $schedule->command('reminders:send')->hourly()->withoutOverlapping();
 */
class ScheduleRemindersCommand extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'صدور یادآوری وظایف  ۲۴ ساعت قبل از موعد مقرر';

    public function handle(): int
    {
        RemindDueTasksJob::dispatch(now()->toDateTimeString());

        $this->info('یادآوری‌های موعد مقرر برای فرستادن queued شد.');

        return self::SUCCESS;
    }
}
