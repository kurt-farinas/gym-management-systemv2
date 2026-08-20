<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $checkedIn = fake()->dateTimeBetween('-1 month', 'now');
        $checkedOut = (clone $checkedIn)->modify('+'.fake()->numberBetween(30, 120).' minutes');

        return [
            'user_id' => User::factory()->client(),
            'checked_in_at' => $checkedIn,
            'checked_out_at' => $checkedOut,
            'duration_minutes' => (int) (($checkedOut->getTimestamp() - $checkedIn->getTimestamp()) / 60),
            'check_in_method' => 'qr',
            'recorded_by_user_id' => null,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_out_at' => null,
            'duration_minutes' => null,
        ]);
    }
}
