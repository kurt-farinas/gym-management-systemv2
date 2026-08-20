<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MealPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MealPlan>
 */
class MealPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true).' Diet Plan',
            'description' => fake()->sentence(),
            'created_by_user_id' => User::factory()->trainer(),
            'assigned_client_id' => null,
            'is_template' => true,
            'target_daily_calories' => 2200,
            'target_protein_grams' => 160.00,
            'target_carbs_grams' => 220.00,
            'target_fat_grams' => 60.00,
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
