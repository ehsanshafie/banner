<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'owner_id',
        'status',
        'start_date',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'start_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function memberRole(int|string $userId): ProjectRole|null
    {
        $role = $this->members()
            ->wherePivot('user_id', $userId)
            ->first()?->pivot?->role;

        return $role !== null ? ProjectRole::fromValue((string) $role) : null;
    }

    public function scopeFilterByStatus(Builder $query, ProjectStatus|string|null $status): Builder
    {
        if ($status instanceof ProjectStatus) {
            return $query->where('status', $status->value);
        }

        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('owner_id', $user->getKey())
                ->orWhereExists(function (Builder $q2) use ($user) {
                    $q2->select(1)
                        ->from('project_members')
                        ->whereColumn('project_members.project_id', 'projects.id')
                        ->where('project_members.user_id', $user->getKey());
                });
        });
    }

    public function isOwner(User $user): bool
    {
        return (int) $this->owner_id === $user->getKey();
    }

    public function isOverdue(): bool
    {
        return $this->due_date instanceof \DateTimeInterface
            && $this->due_date->isPast()
            && $this->status === ProjectStatus::Active;
    }
}
