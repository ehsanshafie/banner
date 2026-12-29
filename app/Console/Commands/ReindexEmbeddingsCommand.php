<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\ReindexTaskEmbeddingJob;
use App\Models\Task;
use Illuminate\Console\Command;

class ReindexEmbeddingsCommand extends Command
{
    protected $signature = 'embeddings:reindex {--limit=500 : حداکثر تعداد وظایف برای index}';

    protected $description = 'بازترخیص embeddingهای معنایی وظایف';

    public function handle(): int
    {
        Task::query()
            ->without('embedding')
            ->chunkById((int) $this->option('limit'), function ($tasks) {
                foreach ($tasks as $task) {
                    ReindexTaskEmbeddingJob::dispatch($task->getKey());
                }
            });

        $this->info('Index معنایی به‌روز شد.');

        return self::SUCCESS;
    }
}
