<?php

declare(strict_types=1);

namespace App\Livewire\Tasks;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Component;

/**
 * Task detail drawer: edit fields, subtasks checklist, comments and
 * time logging — all in-place Livewire updates (no page reloads).
 */
class TaskDetail extends Component
{
    public Task $task;

    public string $title = '';

    public string $description = '';

    public TaskPriority $priority = TaskPriority::Medium;

    public ?string $dueDate = null;

    public ?string $assigneeId = null;

    public string $estimatedHours = '';

    public string $newSubtaskTitle = '';

    public string $commentBody = '';

    public string $timeEntry = '';

    public bool $showTimeForm = false;

    public function subtasks(): Collection
    {
        return $this->task->subtasks()->get();
    }

    public function comments(): Collection
    {
        return $this->task->comments()->with('user')->get();
    }

    public function mount(): void
    {
        $this->syncFromTask();
    }

    private function syncFromTask(): void
    {
        $this->title = $this->task->title;
        $this->description = $this->task->description ?? '';
        $this->priority = $this->task->priority;
        $this->dueDate = optional($this->task->due_date)->toDateString();
        $this->assigneeId = $this->task->assignee_id ? (string) $this->task->assignee_id : null;
        $this->estimatedHours = $this->task->estimated_hours ? (string) $this->task->estimated_hours : '';
    }

    public function updateTask(): void
    {
        $this->authorize('update', $this->task);

        $this->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['nullable', 'string'],
            'dueDate' => ['nullable', 'date'],
            'assigneeId' => ['nullable', 'exists:users,id'],
            'estimatedHours' => ['nullable', 'numeric', 'min:0', 'max:9999'],
        ]);

        $this->task->update([
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'due_date' => $this->dueDate,
            'assignee_id' => $this->assigneeId,
            'estimated_hours' => $this->estimatedHours !== '' ? (float) $this->estimatedHours : null,
        ]);

        if ($this->task->status === TaskStatus::Done) {
            $this->task->update(['completed_at' => now()]);
        }

        $this->dispatch('task-updated', ['task_id' => $this->task->getKey()]);
    }

    public function addSubtask(): void
    {
        $this->authorize('update', $this->task);

        $title = trim($this->newSubtaskTitle);

        if ($title === '') {
            return;
        }

        $this->task->subtasks()->create([
            'title' => $title,
            'is_done' => false,
            'position' => $this->task->subtasks()->max('position') + 1,
        ]);

        $this->newSubtaskTitle = '';
    }

    public function toggleSubtask(string $subtaskId): void
    {
        $this->authorize('update', $this->task);

        $subtask = Subtask::findOrFail($subtaskId);

        $subtask->update(['is_done' => ! $subtask->is_done]);

        $this->dispatch('task-updated', ['task_id' => $this->task->getKey()]);
    }

    public function deleteSubtask(string $subtaskId): void
    {
        $this->authorize('update', $this->task);

        Subtask::findOrFail($subtaskId)->delete();
    }

    public function addComment(): void
    {
        $this->authorize('comment', $this->task);

        $data = (new StoreCommentRequest)->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], ['body.required' => 'متن نظر خالی است.']);

        TaskComment::create([
            'task_id' => $this->task->getKey(),
            'user_id' => auth()->user()->getKey(),
            'body' => $data['body'],
        ]);

        $this->commentBody = '';
    }

    public function logTime(): void
    {
        $this->authorize('update', $this->task);

        $hours = (float) $this->timeEntry;

        if ($hours <= 0) {
            $this->addError('timeEntry', 'زمان صرف‌شده باید بزرگ‌تر از صفر باشد.');

            return;
        }

        $this->task->increment('actual_hours', $hours);

        $this->timeEntry = '';
        $this->showTimeForm = false;
    }

    public function assignees(): Collection
    {
        return User::query()->orderBy('name')->get(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.tasks.task-detail');
    }
}
