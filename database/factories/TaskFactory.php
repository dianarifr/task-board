<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\Status;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'status_id' => Status::factory(),
            'title' => fake()->sentence(4),
            'description' => null,
            'priority' => null,
            'start_date' => null,
            'due_date' => null,
            'position' => 0,
        ];
    }
}
