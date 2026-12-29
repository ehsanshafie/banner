<?php

declare(strict_types=1);

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->ulid()->primary();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status', 32)->default(TaskStatus::Todo->value);
            $table->string('priority', 32)->default(TaskPriority::Medium->value);
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->integer('position')->default(0);
            $table->float('estimated_hours')->nullable();
            $table->float('actual_hours')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Kanban ordering & filtering hot paths
            $table->index(['project_id', 'status', 'position'], 'tasks_board_index');
            $table->index(['project_id', 'assignee_id'], 'tasks_assignee_index');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
