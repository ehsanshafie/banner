<?php

declare(strict_types=1);

use App\Jobs\RemindDueTasksJob;
use App\Models\Task;
use App\Models\User;
use App\Support\Search\TaskSearchService;
use Illuminate\Support\Facades\Notification;

uses(\Tests\TestCase::class);

describe('Due-soon reminders', function () {
    it('notifies assignees of tasks due tomorrow', function () {
        Notification::fake();

        $user = User::factory()->create();
        Task::factory()->create([
            'assignee_id' => $user->getKey(),
            'due_date' => now()->addDay()->toDateString(),
        ]);

        (new RemindDueTasksJob(now()->toDateTimeString()))->handle();

        Notification::assertSentTo(
            $user,
            \App\Notifications\TaskDueSoonNotification::class
        );
    });

    it('skips tasks that are already done', function () {
        Notification::fake();

        $user = User::factory()->create();
        Task::factory()->create([
            'assignee_id' => $user->getKey(),
            'due_date' => now()->addDay()->toDateString(),
            'status' => \App\Enums\TaskStatus::Done,
        ]);

        (new RemindDueTasksJob(now()->toDateTimeString()))->handle();

        Notification::assertNotSentTo($user, \App\Notifications\TaskDueSoonNotification::class);
    });
});

describe('Semantic task search', function () {
    it('returns ranked results for a query', function () {
        $project = \App\Models\Project::factory()->create();
        Task::factory()->create([
            'project_id' => $project->getKey(),
            'title' => 'جلسه طراحی پلتفرم',
            'description' => 'تیم طراحی برای رویداد جدید جلسه می‌گیرد.',
        ]);
        Task::factory()->create([
            'project_id' => $project->getKey(),
            'title' => 'تست کامل اعتبارسنجی',
            'description' => 'موردالتحان ورودی‌ها',
        ]);

        $results = app(TaskSearchService::class)->search('جلسه طراحی');

        expect($results)->not->toBeEmpty()
            ->and($results->first()['task']->title)->toBe('جلسه طراحی پلتفرم')
            ->and($results->first()['score'])->toBeGreaterThan(0);
    });

    it('returns empty results for an empty query', function () {
        expect(app(TaskSearchService::class)->search('   '))->toBeEmpty();
    });
});
