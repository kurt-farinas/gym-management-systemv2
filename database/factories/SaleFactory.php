<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 10, 200);

        return [
            'invoice_number' => 'INV-POS-'.Str::upper(Str::random(8)),
            'customer_user_id' => null,
            'cashier_user_id' => User::factory()->admin(),
            'subtotal' => $subtotal,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'total_amount' => $subtotal,
            'payment_method' => 'cash',
            'status' => 'completed',
            'voided_at' => null,
            'voided_by_user_id' => null,
            'void_reason' => null,
        ];
    }

    public function voided(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'voided',
            'voided_at' => now(),
            'voided_by_user_id' => User::factory()->admin(),
            'void_reason' => 'Customer requested refund',
        ]);
    }
}
