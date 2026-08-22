<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BodyProgressLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BodyProgressLog>
 */
class BodyProgressLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'recorded_date' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'weight_kg' => fake()->randomFloat(2, 55, 110),
            'body_fat_percentage' => fake()->randomFloat(2, 10, 30),
            'chest_cm' => fake()->randomFloat(2, 85, 120),
            'waist_cm' => fake()->randomFloat(2, 65, 105),
            'hips_cm' => fake()->randomFloat(2, 85, 115),
            'arms_cm' => fake()->randomFloat(2, 28, 48),
            'thighs_cm' => fake()->randomFloat(2, 48, 70),
            'front_photo_path' => null,
            'side_photo_path' => null,
            'back_photo_path' => null,
            'notes' => null,
        ];
    }
}
