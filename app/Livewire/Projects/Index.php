<?php

declare(strict_types=1);

namespace App\Livewire\Projects;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';

    public ?ProjectStatus $statusFilter = null;

    // Create-project modal state
    public bool $showCreate = false;

    public string $newName = '';

    public string $newDescription = '';

    public string $newDueDate = '';

    public array $newMemberIds = [];

    #[Computed]
    public function projects(): Collection
    {
        return Project::query()
            ->forUser(auth()->user())
            ->when($this->statusFilter, fn ($q, $s) => $q->where('status', $s->value))
            ->when($this->search !== '', fn ($q) => $q->where(function ($q2) {
                $q2->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            }))
            ->latest()
            ->get()
            ->load(['owner', 'members']);
    }

    public function create(): void
    {
        $this->validate([
            'newName' => ['required', 'string', 'max:150'],
            'newDescription' => ['nullable', 'string', 'max:5000'],
            'newDueDate' => ['nullable', 'date'],
        ]);

        $project = Project::create([
            'name' => $this->newName,
            'description' => $this->newDescription ?: null,
            'due_date' => $this->newDueDate ?: null,
            'status' => ProjectStatus::Planning,
            'owner_id' => auth()->user()->getKey(),
        ]);

        foreach ($this->newMemberIds as $memberId) {
            $project->members()->attach((int) $memberId, ['role' => ProjectRole::Member->value]);
        }

        $this->reset([
            'showCreate',
            'newName',
            'newDescription',
            'newDueDate',
            'newMemberIds',
        ]);

        $this->dispatch('toast', ['message' => 'پروژه با موفقیت ایجاد شد.', 'type' => 'success']);
    }

    public function setStatusFilter(?string $status): void
    {
        $this->statusFilter = $status !== null ? ProjectStatus::fromValue($status) : null;
    }

    public function render()
    {
        return view('livewire.projects.index');
    }
}
