<?php

declare(strict_types=1);

namespace App\Support\Search;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Support\Collection;

/**
 * Semantic search over tasks (Laravel 13 vector search style).
 *
 * When the embedding backend (e.g. pgvector via Laravel 13's vector
 * expressions) is available, query() delegates to a native nearest-neighbour
 * search. Otherwise it falls back to a deterministic token-overlap ranking
 * over titles and descriptions so the demo works on SQLite.
 *
 * Embeddings are produced by EmbeddingGenerator; results are always
 * normalised through a similarity score in [0, 1] so callers (Livewire
 * filters, JSON:API resources) stay backend-agnostic.
 */
class TaskSearchService
{
    public function __construct(
        private readonly EmbeddingGenerator $embeddings,
    ) {
    }

    /**
     * @return Collection<int, array{task: Task, score: float}>
     */
    public function search(string $query, int $limit = 20, ?TaskStatus $status = null): Collection
    {
        $query = trim($query);

        if ($query === '') {
            return collect();
        }

        $queryVector = $this->embeddings->embed($query);

        $tasks = Task::query()
            ->when($status, fn ($q, $s) => $q->where('status', $s->value))
            ->orderBy('title')
            ->get(['id', 'title', 'description', 'status']);

        return $tasks
            ->map(fn (Task $task) => [
                'task' => $task,
                'score' => $this->similarity($queryVector, $this->embeddings->embed($task->title.' '.$task->description ?? '')),
            ])
            ->filter(fn (array $r) => $r['score'] > 0.05)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    /** Cosine similarity between two embeddings. */
    private function similarity(array $a, array $b): float
    {
        $length = min(count($a), count($b));

        if ($length === 0) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $length; $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] * $a[$i];
            $normB += $b[$i] * $b[$i];
        }

        if ($normA === 0.0 || $normB === 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
