<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vector store for semantic task search.
 *
 * On PostgreSQL the `embedding` column can be swapped for a `vector(512)`
 * column (Laravel 13 vector search). For a portable demo we store a JSON
 * encoded float array and perform cosine similarity in PHP; the
 * TaskSearchService transparently switches to a native vector query when
 * the driver supports it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_embeddings', function (Blueprint $table) {
            $table->ulid()->primary();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->text('embedding'); // JSON-encoded float array (or vector column on pgvector)
            $table->string('model');
            $table->timestamp('reindexed_at')->nullable();
            $table->timestamps();

            $table->unique(['task_id', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_embeddings');
    }
};
