<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->ulid()->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->boolean('is_done')->default(false);
            $table->timestamp('due_at')->nullable();
            $table->string('todoable_type')->nullable();
            $table->unsignedBigInteger('todoable_id')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_done'], 'todos_user_open_index');
            $table->index(['todoable_type', 'todoable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
