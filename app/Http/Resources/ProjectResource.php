<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\ProjectStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'id' => (string) $this->getKey(),
                'type' => 'projects',
                'attributes' => [
                    'name' => $this->name,
                    'description' => $this->description,
                    'status' => $this->status instanceof ProjectStatus ? $this->status->value : $this->status,
                    'start_date' => optional($this->start_date)->toDateString(),
                    'due_date' => optional($this->due_date)->toDateString(),
                    'owner_id' => $this->owner_id,
                ],
                'relationships' => [
                    'members' => $this->whenLoaded('members', fn () => [
                        'data' => $this->members->map(fn ($m) => [
                            'type' => 'users',
                            'id' => (string) $m->getKey(),
                        ])->all(),
                    ]),
                    'tasks' => ['meta' => ['count' => $this->tasks()->count()]],
                ],
            ],
        ];
    }
}
