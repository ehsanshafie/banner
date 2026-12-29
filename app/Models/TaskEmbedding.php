<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stored semantic embedding of a task (see task_embeddings migration).
 * On pgvector deployments `embedding` becomes a vector(N) column and
 * similarity queries run natively.
 */
class TaskEmbedding extends Model
{
    protected $fillable = [
        'task_id',
        'embedding',
        'model',
        'reindexed_at',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * @return array<int, float>
     */
    public function toVector(): array
    {
        $decoded = json_decode($this->embedding, true);

        return is_array($decoded) ? array_map('floatval', $decoded) : [];
    }
}
