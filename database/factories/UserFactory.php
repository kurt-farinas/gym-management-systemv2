<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'client',
            'phone' => fake()->phoneNumber(),
            'profile_photo_path' => null,
            'status' => 'active',
            'qr_code_token' => Str::random(64),
            'membership_type' => 'monthly',
            'membership_status' => 'active',
            'membership_expires_at' => now()->addMonth()->toDateString(),
            'assigned_trainer_id' => null,
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => fake()->phoneNumber(),
            'health_conditions' => null,
            'notes' => null,
            'specialization' => null,
            'bio' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'qr_code_token' => null,
            'membership_type' => null,
            'membership_status' => 'none',
            'membership_expires_at' => null,
        ]);
    }

    public function trainer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'trainer',
            'qr_code_token' => null,
            'membership_type' => null,
            'membership_status' => 'none',
            'membership_expires_at' => null,
            'specialization' => fake()->randomElement(['Strength & Conditioning', 'HIIT', 'Yoga', 'Bodybuilding', 'Weight Loss']),
            'bio' => fake()->paragraph(),
        ]);
    }

    public function client(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'client',
            'qr_code_token' => Str::random(64),
            'membership_type' => fake()->randomElement(['monthly', 'quarterly', 'annual']),
            'membership_status' => 'active',
            'membership_expires_at' => now()->addMonths(1)->toDateString(),
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
