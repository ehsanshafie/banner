<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API style resource for tasks (Laravel 13 JSON:API Resources).
 */
class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'id' => (string) $this->getKey(),
                'type' => 'tasks',
                'attributes' => [
                    'title' => $this->title,
                    'description' => $this->description,
                    'status' => $this->status instanceof TaskStatus ? $this->status->value : $this->status,
                    'priority' => $this->priority instanceof TaskPriority ? $this->priority->value : $this->priority,
                    'assignee_id' => $this->assignee_id,
                    'due_date' => optional($this->due_date)->toDateString(),
                    'position' => $this->position,
                    'estimated_hours' => $this->estimated_hours,
                    'actual_hours' => $this->actual_hours,
                    'completed_at' => optional($this->completed_at)->toIso8601String(),
                    'is_overdue' => $this->resource->isOverdue(),
                    'checklist_progress' => $this->resource->checklistProgress(),
                ],
                'relationships' => [
                    'project' => ['data' => ['type' => 'projects', 'id' => (string) $this->project_id]],
                    'assignee' => $this->whenLoaded('assignee', fn () => [
                        'data' => $this->assignee
                            ? ['type' => 'users', 'id' => (string) $this->assignee->getKey()]
                            : null,
                    ]),
                    'subtasks' => $this->whenLoaded('subtasks', fn () => [
                        'data' => $this->subtasks->map(fn ($s) => [
                            'type' => 'subtasks',
                            'id' => (string) $s->getKey(),
                        ])->all(),
                    ]),
                    'comments' => ['meta' => ['count' => $this->comments()->count()]],
                ],
            ],
        ];
    }
}
