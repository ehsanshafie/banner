<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('queue')->default('default');
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');

            $table->index(['queue', 'reserved_at'], 'jobs_queue_reserved_index');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->longText('payload');
            $table->unsignedInteger('total_jobs');
            $table->unsignedInteger('pending_jobs');
            $table->unsignedInteger('failed_jobs');
            $table->unsignedInteger('completed_jobs');
            $table->string('status', 32);
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('uuid');
            $table->longText('connection');
            $table->longText('queue');
            $table->text('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();

            $table->unique('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
    }
};
