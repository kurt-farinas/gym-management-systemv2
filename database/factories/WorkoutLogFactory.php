<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkoutLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutLog>
 */
class WorkoutLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'workout_plan_id' => null,
            'title' => fake()->words(2, true).' Workout',
            'performed_at' => fake()->dateTimeBetween('-2 weeks', 'now'),
            'duration_minutes' => fake()->numberBetween(30, 90),
            'notes' => fake()->sentence(),
        ];
    }
}
