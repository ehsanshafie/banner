<?php

declare(strict_types=1);

namespace App\Livewire\Kanban;

use App\Actions\MoveTaskAction;
use App\Data\Dto\KanbanMove;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Collection;
use Livewire\Component;

/**
 * Kanban column island (Livewire 4 Islands): each column renders and
 * paginates independently, so dragging a card into a column updates only
 * the affected islands — never the whole page.
 */
class Column extends Component
{
    public int $pageSize = 25;

    public TaskStatus $status;

    public Project $project;

    /** @var Collection<int, Task> */
    public Collection $tasks = collect();

    public int $total = 0;

    public bool $hasMore = false;

    public array $cursor = [];

    public function mount(): void
    {
        $this->reload();
    }

    public function reload(): void
    {
        $this->loadPage();
    }

    /** Load the next page_size tasks using keyset (cursor) pagination. */
    public function loadPage(bool $reset = true): void
    {
        if ($reset) {
            $this->cursor = [];
        }

        $query = Task::query()
            ->where('project_id', $this->project->getKey())
            ->where('status', $this->status->value)
            ->orderedForBoard()
            ->withCount('comments')
            ->with('subtasks:id,is_done');

        if ($this->cursor !== []) {
            $query->where(function ($q) {
                $q->where('position', '>', $this->cursor['position'])
                    ->orWhere(function ($q2) {
                        $q2->where('position', '=', $this->cursor['position'])
                            ->where('id', '<', $this->cursor['id']);
                    });
            });
        }

        $page = $query->limit($this->pageSize + 1)->get();

        $this->hasMore = $page->count() > $this->pageSize;
        $this->tasks = $reset
            ? $page->take($this->pageSize)
            : $this->tasks->merge($page->take($this->pageSize));

        $last = $this->tasks->last();
        if ($last) {
            $this->cursor = ['position' => $last->position, 'id' => $last->getKey()];
        }

        $this->total = Task::query()
            ->where('project_id', $this->project->getKey())
            ->where('status', $this->status->value)
            ->count();
    }

    /**
     * Called from the Alpine/Sortable drop handler.
     *
     * Optimistic UI: the card has already visually moved under the cursor;
     * this persists status + ordering atomically.
     */
    public function move(string $taskId, int $newIndex): void
    {
        $task = Task::findOrFail($taskId);

        $this->authorize('update', $task);

        (new MoveTaskAction)($task, new KanbanMove(
            taskId: $task->getKey(),
            toStatus: $this->status,
            newPosition: $newIndex,
        ));

        $this->reload();

        // Tell sibling column islands to re-sync their counts / WIP badges.
        $this->dispatch('kanban-moved', [
            'project_id' => $this->project->getKey(),
            'status' => $this->status->value,
        ]);
    }

    /** Request the parent page to open the task drawer. */
    public function openTask(string $taskId): void
    {
        $this->dispatch('task-open', [
            'task_id' => $taskId,
            'project_id' => $this->project->getKey(),
        ]);
    }

    /**
     * Listens for board moves (including from sibling islands) and re-syncs
     * this column when the move belongs to the same project.
     */
    public function reloadOnKanbanMoved(array $payload): void
    {
        if ((string) ($payload['project_id'] ?? '') === (string) $this->project->getKey()) {
            $this->reload();
        }
    }

    public function wipLimit(): int
    {
        return (int) config('kanban.wip_limits.'.$this->status->value, 0);
    }

    public function exceedsWip(): bool
    {
        $limit = $this->wipLimit();

        return $limit > 0 && $this->total > $limit;
    }

    public function render()
    {
        return view('livewire.kanban.column');
    }
}
