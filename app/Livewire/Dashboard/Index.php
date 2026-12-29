<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\Todo;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Overview dashboard: project counts, open/overdue/upcoming tasks,
 * personal open todos — with lightweight CSS bar charts (no chart dep).
 */
class Index extends Component
{
    #[Computed]
    public function stats(): array
    {
        $user = auth()->user();

        return [
            'projects_total' => Project::query()->forUser($user)->count(),
            'projects_active' => Project::query()->forUser($user)->where('status', ProjectStatus::Active->value)->count(),
            'projects_overdue' => Project::query()->forUser($user)->where('status', ProjectStatus::Active->value)
                ->where('due_date', '<', now()->toDateString())->count(),
            'tasks_open' => Task::query()
                ->whereIn('project_id', $user->projects()->pluck('id')->all())
                ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value, TaskStatus::Review->value])
                ->count(),
            'tasks_overdue' => Task::query()
                ->whereIn('project_id', $user->projects()->pluck('id')->all())
                ->overdue()
                ->count(),
            'todos_open' => Todo::query()->forUser($user)->open()->count(),
        ];
    }

    #[Computed]
    public function upcomingTasks(): Collection
    {
        return Task::query()
            ->whereIn('project_id', auth()->user()->projects()->pluck('id')->all())
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now()->toDateString())
            ->where('status', '!=', TaskStatus::Done->value)
            ->orderBy('due_date')
            ->limit(8)
            ->get(['id', 'title', 'due_date', 'status', 'priority', 'project_id']);
    }

    #[Computed]
    public function overdueTasks(): Collection
    {
        return Task::query()
            ->whereIn('project_id', auth()->user()->projects()->pluck('id')->all())
            ->overdue()
            ->orderBy('due_date')
            ->limit(8)
            ->get(['id', 'title', 'due_date', 'status', 'priority', 'project_id']);
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
