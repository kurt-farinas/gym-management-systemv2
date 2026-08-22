<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Main Gym Floor', 'Aerobics Studio', 'Spinning Studio', 'Sauna Room', 'Locker Room A', 'Recovery Lounge']),
            'description' => fake()->sentence(),
            'capacity' => fake()->numberBetween(10, 80),
            'status' => 'open',
        ];
    }
}
