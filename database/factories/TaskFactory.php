<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->words(4, true),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(array_map(fn ($c) => $c->value, TaskStatus::cases())),
            'priority' => fake()->randomElement(array_map(fn ($c) => $c->value, TaskPriority::cases())),
            'due_date' => fake()->dateTimeBetween('-2 weeks', '+2 weeks'),
            'position' => fake()->numberBetween(0, 100),
            'estimated_hours' => fake()->randomFloat(2, 0.5, 40),
            'actual_hours' => fake()->randomFloat(2, 0, 20),
        ];
    }
}
