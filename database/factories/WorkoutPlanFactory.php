<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutPlan>
 */
class WorkoutPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true).' Plan',
            'description' => fake()->sentence(),
            'created_by_user_id' => User::factory()->trainer(),
            'assigned_client_id' => null,
            'is_template' => true,
            'difficulty_level' => 'intermediate',
            'days_per_week' => 3,
        ];
    }

    public function assigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_template' => false,
            'assigned_client_id' => User::factory()->client(),
        ]);
    }
}
