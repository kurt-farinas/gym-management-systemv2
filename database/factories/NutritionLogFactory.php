<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Meal;
use App\Models\NutritionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NutritionLog>
 */
class NutritionLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'meal_id' => Meal::factory(),
            'meal_name' => fake()->words(2, true),
            'consumed_at' => fake()->dateTimeBetween('-1 week', 'now'),
            'calories' => fake()->numberBetween(300, 700),
            'protein_grams' => fake()->randomFloat(2, 20, 50),
            'carbs_grams' => fake()->randomFloat(2, 30, 80),
            'fat_grams' => fake()->randomFloat(2, 5, 25),
            'notes' => null,
        ];
    }
}
