<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Dto\KanbanMove;
use App\Models\Task;
use App\Enums\TaskStatus;
use Illuminate\Support\Facades\DB;

/**
 * Applies a Kanban drag & drop move atomically: status transition +
 * position re-indexing so every column keeps a dense 0..n ordering.
 */
class MoveTaskAction
{
    public function __invoke(Task $task, KanbanMove $move): Task
    {
        return DB::transaction(function () use ($task, $move) {
            $task->loadMissing('project');

            if ($task->status === TaskStatus::Done && $move->toStatus !== TaskStatus::Done) {
                $task->completed_at = null;
            }

            if ($move->toStatus === TaskStatus::Done && $task->status !== TaskStatus::Done) {
                $task->completed_at = now();
            }

            $task->status = $move->toStatus;
            $task->save();

            $this->reindexColumn($task->project->id, $move->toStatus, $task, $move->newPosition);

            return $task->refresh();
        });
    }

    /**
     * Make positions dense: shift tasks between old and new positions so the
     * dragged card lands exactly on newPosition without gaps.
     */
    private function reindexColumn(string $projectId, TaskStatus $status, Task $moved, int $newPosition): void
    {
        $column = Task::query()
            ->where('project_id', $projectId)
            ->where('status', $status->value)
            ->orderBy('position')
            ->get(['id', 'position']);

        // Rebuild the ordered id list with the moved task inserted at newPosition.
        $ordered = $column
            ->reject(fn (Task $t) => $t->id === $moved->getKey())
            ->values();

        $ordered->splice(min($newPosition, $ordered->count()), 0, $moved);

        foreach ($ordered as $position => $task) {
            Task::query()
                ->where('id', $task->getKey())
                ->update(['position' => $position]);
        }
    }
}
