<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\WorkoutLog;
use App\Models\WorkoutLogItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutLogItem>
 */
class WorkoutLogItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'workout_log_id' => WorkoutLog::factory(),
            'exercise_id' => Exercise::factory(),
            'set_number' => 1,
            'reps_completed' => fake()->numberBetween(8, 12),
            'weight_kg' => fake()->randomFloat(2, 20, 100),
            'rpe' => fake()->randomFloat(1, 6, 9),
            'notes' => null,
        ];
    }
}
