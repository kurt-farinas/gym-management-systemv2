<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meal>
 */
class MealFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Grilled Chicken & Rice', 'Oatmeal & Whey Protein', 'Salmon with Asparagus', 'Greek Yogurt & Berries', 'Egg White Omelette', 'Steak & Sweet Potato']),
            'category' => fake()->randomElement(['breakfast', 'lunch', 'dinner', 'snack_1', 'snack_2', 'pre_workout', 'post_workout']),
            'calories' => fake()->numberBetween(250, 800),
            'protein_grams' => fake()->randomFloat(2, 20, 60),
            'carbs_grams' => fake()->randomFloat(2, 20, 80),
            'fat_grams' => fake()->randomFloat(2, 5, 30),
            'ingredients' => fake()->paragraph(),
            'recipe_instructions' => fake()->paragraph(),
            'created_by_user_id' => User::factory()->trainer(),
        ];
    }
}
