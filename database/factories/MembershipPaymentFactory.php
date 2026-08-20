<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MembershipPayment>
 */
class MembershipPaymentFactory extends Factory
{
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-2 months', 'now');
        $endDate = (clone $startDate)->modify('+1 month');

        return [
            'user_id' => User::factory()->client(),
            'amount' => fake()->randomElement([50.00, 100.00, 150.00, 300.00]),
            'payment_method' => 'cash',
            'plan_type' => 'monthly',
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'invoice_number' => 'INV-MEM-'.Str::upper(Str::random(8)),
            'received_by_user_id' => User::factory()->admin(),
            'notes' => null,
        ];
    }
}
