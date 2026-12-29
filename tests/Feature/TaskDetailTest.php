<?php

declare(strict_types=1);

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;

uses(\Tests\TestCase::class);

describe('Task detail drawer (Livewire)', function () {
    it('creates and toggles subtasks', function () {
        $this->actingAs(User::factory()->create());

        $project = Project::factory()->create();
        $task = Task::factory()->create(['project_id' => $project->getKey()]);

        Livewire::test(\App\Livewire\Tasks\TaskDetail::class, ['task' => $task])
            ->set('newSubtaskTitle', 'تست جدید')
            ->call('addSubtask')
            ->assertHasNoErrors();

        expect($task->subtasks()->where('title', 'تست جدید')->exists())->toBeTrue();

        $subtask = Subtask::firstWhere('task_id', $task->getKey());

        Livewire::test(\App\Livewire\Tasks\TaskDetail::class, ['task' => $task->refresh()])
            ->call('toggleSubtask', $subtask->getKey());

        expect($subtask->refresh()->is_done)->toBeTrue();
    });

    it('logs time against the task', function () {
        $this->actingAs(User::factory()->create());

        $task = Task::factory()->create(['actual_hours' => 2.0]);

        Livewire::test(\App\Livewire\Tasks\TaskDetail::class, ['task' => $task])
            ->set('timeEntry', '1.5')
            ->call('logTime');

        expect($task->refresh()->actual_hours)->toBe(3.5);
    });

    it('posts comments', function () {
        $this->actingAs(User::factory()->create());

        $task = Task::factory()->create();

        Livewire::test(\App\Livewire\Tasks\TaskDetail::class, ['task' => $task])
            ->set('commentBody', 'کامنت تست')
            ->call('addComment')
            ->assertHasNoErrors();

        expect(TaskComment::where('task_id', $task->getKey())->where('body', 'کامنت تست')->exists())->toBeTrue();
    });
});

describe('Natural language task creation', function () {
    it('creates a task from a natural language sentence', function () {
        $this->actingAs(User::factory()->create());

        $project = Project::factory()->create();

        Livewire::test(\App\Livewire\Tasks\CreateTaskModal::class, ['project' => $project])
            ->set('input', 'فردا جلسه با تیم بازاریابی')
            ->call('parse')
            ->call('confirm')
            ->assertHasNoErrors();

        $task = Task::latest('id')->first();

        expect($task->project_id)->toBe($project->getKey())
            ->and($task->title)->toBe('جلسه با تیم بازاریابی')
            ->and($task->status)->toBe(TaskStatus::Todo)
            ->and($task->due_date?->toDateString())->toBe(now()->addDay()->toDateString());
    });
});
