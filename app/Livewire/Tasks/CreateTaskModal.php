<?php

declare(strict_types=1);

namespace App\Livewire\Tasks;

use App\Data\Dto\TaskIntent;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Support\Nlp\TaskIntentParser;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Natural-language quick-create modal ("AI Agents as Interface" trend).
 *
 * Flow: user types a sentence → parser extracts title / due date / priority
 * → a preview shows exactly what the system understood (Transparency &
 * Control) → user confirms or edits. Uncertain extractions surface as
 * warnings instead of silently guessing.
 */
class CreateTaskModal extends Component
{
    public Project $project;

    public string $input = '';

    public ?TaskIntent $intent = null;

    public bool $open = false;

    public function open(): void
    {
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
        $this->input = '';
        $this->intent = null;
    }

    #[Computed]
    public function members(): Collection
    {
        return $this->project->members()->with('user')->get()->pluck('user', 'user_id');
    }

    public function parse(): void
    {
        $this->intent = app(TaskIntentParser::class)->parse($this->input);
    }

    public function confirm(): void
    {
        $this->validate([
            'intent.title' => ['required', 'string', 'max:200'],
        ]);

        $task = Task::create([
            'project_id' => $this->project->getKey(),
            'title' => $this->intent->title,
            'description' => $this->intent->description,
            'status' => TaskStatus::Todo,
            'priority' => $this->intent->priority ?? TaskPriority::Medium,
            'due_date' => $this->intent->dueDate,
            'position' => Task::query()->where('project_id', $this->project->getKey())->max('position') + 1,
        ]);

        if ($this->intent->assigneeName !== null) {
            $assignee = User::query()->where('name', 'like', '%'.$this->intent->assigneeName.'%')->first();
            if ($assignee) {
                $task->update(['assignee_id' => $assignee->getKey()]);
            }
        }

        $this->dispatch('task-created', ['task_id' => $task->getKey()]);
        $this->dispatch('toast', ['message' => 'وظیفه از زبان طبیعی ایجاد شد.', 'type' => 'success']);
        $this->close();
    }

    public function render()
    {
        return view('livewire.tasks.create-task-modal');
    }
}
