<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Meal;
use App\Models\MealPlan;
use App\Models\MealPlanItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MealPlanItem>
 */
class MealPlanItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'meal_plan_id' => MealPlan::factory(),
            'meal_id' => Meal::factory(),
            'day_of_week' => fake()->randomElement(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']),
            'meal_time' => fake()->randomElement(['breakfast', 'lunch', 'dinner', 'snack_1', 'snack_2', 'pre_workout', 'post_workout']),
            'portion_multiplier' => 1.00,
            'notes' => null,
        ];
    }
}
