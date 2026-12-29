<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Personal todo — can be attached (polymorphically) to a Task or Project
 * or remain standalone.
 */
class Todo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'is_done',
        'due_at',
        'todoable_type',
        'todoable_id',
    ];

    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'due_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function todoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->getKey());
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_done', false);
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('is_done', false)
            ->whereNotNull('due_at')
            ->where('due_at', '<', now());
    }

    public function isOverdue(): bool
    {
        return ! $this->is_done && $this->due_at !== null && $this->due_at->isPast();
    }
}
