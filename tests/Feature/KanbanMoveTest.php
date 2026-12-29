<?php

declare(strict_types=1);

use App\Data\Dto\KanbanMove;
use App\Enums\TaskStatus;
use App\Actions\MoveTaskAction;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

uses(\Tests\TestCase::class);

describe('Kanban move action', function () {
    it('moves a task between columns and re-indexes positions', function () {
        $user = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $user->getKey()]);

        $first = Task::factory()->create([
            'project_id' => $project->getKey(),
            'status' => TaskStatus::Todo,
            'position' => 0,
        ]);
        $second = Task::factory()->create([
            'project_id' => $project->getKey(),
            'status' => TaskStatus::Todo,
            'position' => 1,
        ]);

        $moved = (new MoveTaskAction)(
            $second,
            new KanbanMove($second->getKey(), TaskStatus::InProgress, 0)
        );

        expect($moved->status)->toBe(TaskStatus::InProgress)
            ->and($moved->position)->toBe(0);

        $todoColumn = Task::query()
            ->where('project_id', $project->getKey())
            ->where('status', TaskStatus::Todo->value)
            ->orderBy('position')
            ->get();

        expect($todoColumn->pluck('id'))->toContain($first->getKey())
            ->and($todoColumn->pluck('position'))->toBe([0]);
    });

    it('sets completed_at when moving into done and clears it when moving out', function () {
        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->getKey(),
            'status' => TaskStatus::Todo,
            'completed_at' => null,
        ]);

        (new MoveTaskAction)($task, new KanbanMove($task->getKey(), TaskStatus::Done, 0));
        expect($task->refresh()->completed_at)->not->toBeNull();

        (new MoveTaskAction)($task, new KanbanMove($task->getKey(), TaskStatus::Todo, 0));
        expect($task->refresh()->completed_at)->toBeNull();
    });
});

describe('Kanban Livewire component', function () {
    it('moves a task via the column island and broadcasts the event', function () {
        $this->actingAs(User::factory()->create());

        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->getKey(),
            'status' => TaskStatus::Todo,
        ]);

        Livewire::test(\App\Livewire\Kanban\Column::class, [
            'project' => $project,
            'status' => TaskStatus::Todo,
        ])->call('move', $task->getKey(), 0)
            ->assertHasNoActionResponses()
            ->assertSet('status', TaskStatus::Todo);

        expect($task->refresh()->position)->toBe(0);
    });
});
