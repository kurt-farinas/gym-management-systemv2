<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Treadmill T900', 'Power Rack PRO', 'Leg Press Machine', 'Cable Crossover', 'Dumbbell Set 5-50kg', 'Rowing Machine']),
            'serial_number' => 'EQ-'.Str::upper(Str::random(8)),
            'category' => fake()->randomElement(['Cardio', 'Strength', 'Free Weights', 'Functional']),
            'purchase_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'purchase_cost' => fake()->randomFloat(2, 500, 5000),
            'status' => 'operational',
            'last_maintenance_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'next_maintenance_due' => fake()->dateTimeBetween('now', '+6 months')->format('Y-m-d'),
            'location' => fake()->randomElement(['Floor 1 - Cardio Zone', 'Floor 1 - Free Weights', 'Floor 2 - Strength Area']),
            'notes' => null,
        ];
    }
}
