<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Barbell Bench Press', 'Squat', 'Deadlift', 'Overhead Press', 'Pull-Up', 'Dumbbell Bicep Curl', 'Tricep Extension', 'Plank', 'Lat Pulldown']),
            'category' => fake()->randomElement(['Chest', 'Back', 'Legs', 'Shoulders', 'Arms', 'Core', 'Cardio']),
            'equipment_needed' => fake()->randomElement(['Barbell', 'Dumbbells', 'Cable', 'Bodyweight', 'Machine']),
            'difficulty_level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'description' => fake()->paragraph(),
            'instructions' => fake()->paragraph(),
            'video_url' => null,
            'created_by_user_id' => User::factory()->trainer(),
        ];
    }
}
