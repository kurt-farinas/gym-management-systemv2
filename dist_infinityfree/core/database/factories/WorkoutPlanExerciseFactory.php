<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\WorkoutPlan;
use App\Models\WorkoutPlanExercise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutPlanExercise>
 */
class WorkoutPlanExerciseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'workout_plan_id' => WorkoutPlan::factory(),
            'exercise_id' => Exercise::factory(),
            'day_of_week' => fake()->randomElement(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']),
            'order' => 1,
            'sets' => 3,
            'reps' => '8-12',
            'target_weight_kg' => fake()->randomFloat(2, 20, 100),
            'rest_seconds' => 60,
            'notes' => null,
        ];
    }
}
