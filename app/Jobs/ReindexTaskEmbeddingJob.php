<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Task;
use App\Support\Search\EmbeddingGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Attributes\Backoff;
use Illuminate\Foundation\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Re-computes and stores the semantic embedding of a single task.
 */
#[Tries(5)]
#[Backoff(seconds: 15, multiplier: 2)]
class ReindexTaskEmbeddingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $taskId,
    ) {
    }

    public function handle(EmbeddingGenerator $embeddings): void
    {
        $task = Task::find($this->taskId);

        if ($task === null) {
            return;
        }

        $task->embedding()->updateOrCreate(
            ['model' => EmbeddingGenerator::class],
            [
                'embedding' => json_encode($embeddings->embed($task->title.' '.$task->description ?? '')),
                'reindexed_at' => now(),
            ]
        );
    }
}
