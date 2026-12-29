<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    protected $model = Todo::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->words(3, true),
            'is_done' => fake()->boolean(30),
            'due_at' => fake()->dateTimeBetween('-1 week', '+1 week'),
        ];
    }
}
