<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feedback>
 */
class FeedbackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'category' => fake()->randomElement(['general', 'trainer', 'facility', 'equipment', 'app']),
            'rating' => fake()->numberBetween(1, 5),
            'message' => fake()->paragraph(),
            'status' => 'pending',
            'admin_response' => null,
            'responded_by_user_id' => null,
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resolved',
            'admin_response' => 'Thank you for your feedback! This has been addressed.',
            'responded_by_user_id' => User::factory()->admin(),
        ]);
    }
}
