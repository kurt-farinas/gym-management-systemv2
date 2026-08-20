<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\TrainerBooking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainerBooking>
 */
class TrainerBookingFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('now', '+2 weeks');
        $endsAt = (clone $startsAt)->modify('+1 hour');

        return [
            'client_user_id' => User::factory()->client(),
            'trainer_user_id' => User::factory()->trainer(),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'pending',
            'notes' => fake()->sentence(),
            'cancellation_reason' => null,
            'cancelled_by_user_id' => null,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancellation_reason' => 'Schedule conflict',
        ]);
    }
}
