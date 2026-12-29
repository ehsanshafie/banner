<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'parent_task_id',
        'title',
        'description',
        'status',
        'priority',
        'assignee_id',
        'due_date',
        'position',
        'estimated_hours',
        'actual_hours',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
            'due_date' => 'date',
            'completed_at' => 'datetime',
            'estimated_hours' => 'float',
            'actual_hours' => 'float',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function parentTask(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_task_id')->orderBy('position');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderBy('position');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->orderBy('created_at');
    }

    public function embedding(): HasOne
    {
        return $this->hasOne(TaskEmbedding::class);
    }

    public function scopeFilterByStatus(Builder $query, TaskStatus|string|null $status): Builder
    {
        if ($status instanceof TaskStatus) {
            return $query->where('status', $status->value);
        }

        return $status ? $query->where('status', $status) : $query;
    }

    /** Ordered for Kanban columns — position first, then recency. */
    public function scopeOrderedForBoard(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id', 'desc');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('due_date', '<', now()->toDateString())
            ->where('status', '!=', TaskStatus::Done->value);
    }

    public function isOverdue(): bool
    {
        return $this->due_date instanceof \DateTimeInterface
            && $this->due_date->isPast()
            && $this->status !== TaskStatus::Done;
    }

    /** Progress of the checklist as a 0..1 ratio. */
    public function checklistProgress(): float
    {
        $total = $this->subtasks()->count();

        if ($total === 0) {
            return 0.0;
        }

        $done = $this->subtasks()->where('is_done', true)->count();

        return $done / $total;
    }
}
