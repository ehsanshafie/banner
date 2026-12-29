<?php

declare(strict_types=1);

namespace App\Livewire\Projects;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Models\Project;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Project overview + Kanban board. The board columns are rendered as
 * Livewire 4 islands so each column renders and updates independently.
 */
class Show extends Component
{
    public Project $project;

    /** Task whose drawer is currently open (set via task-open event). */
    public ?string $openTaskId = null;

    /**
     * Opens the task detail drawer when a Kanban card requests it.
     */
    public function handleTaskOpen(array $payload): void
    {
        $this->openTaskId = $payload['task_id'];
    }

    #[Computed]
    public function boardStats(): array
    {
        return TaskStatus::cases()->mapWithKeys(fn (TaskStatus $status) => [
            $status->value => $this->project->tasks()->where('status', $status->value)->count(),
        ])->all();
    }

    #[Computed]
    public function isManager(): bool
    {
        $role = $this->project->memberRole(auth()->user()->getKey());

        return $role?->canManage() ?? $this->project->isOwner(auth()->user());
    }

    public function updateStatus(ProjectStatus $status): void
    {
        $this->authorize('manage', $this->project);

        $this->project->update(['status' => $status]);
    }

    public function render()
    {
        return view('livewire.projects.show');
    }
}
