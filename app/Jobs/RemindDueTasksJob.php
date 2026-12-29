<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Task;
use App\Enums\TaskStatus;
use App\Notifications\TaskDueSoonNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Attributes\Backoff;
use Illuminate\Foundation\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

/**
 * Sends "due in 24h" reminders for tasks whose due date is tomorrow.
 *
 * The #[Tries] / #[Backoff] attributes (Laravel 13 job attributes) give
 * automatic retry with exponential backoff without boilerplate.
 */
#[Tries(3)]
#[Backoff(seconds: 30, multiplier: 2)]
class RemindDueTasksJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $runAt,
    ) {
    }

    public function handle(): void
    {
        $tomorrow = Carbon::tomorrow();

        Task::query()
            ->where('due_date', $tomorrow->toDateString())
            ->where('status', '!=', TaskStatus::Done->value)
            ->with('assignee')
            ->chunkById(100, function ($tasks) {
                foreach ($tasks as $task) {
                    if ($task->assignee !== null) {
                        $task->assignee->notify(new TaskDueSoonNotification($task));
                    }
                }
            });
    }
}
