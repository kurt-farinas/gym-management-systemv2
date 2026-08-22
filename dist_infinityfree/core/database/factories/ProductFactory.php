<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $cost = fake()->randomFloat(2, 5, 50);
        $selling = $cost * fake()->randomFloat(2, 1.3, 2.0);

        return [
            'name' => fake()->words(2, true),
            'sku' => 'SKU-'.Str::upper(Str::random(6)),
            'category' => fake()->randomElement(['Supplements', 'Beverages', 'Apparel', 'Accessories']),
            'cost_price' => $cost,
            'selling_price' => round($selling, 2),
            'stock_quantity' => fake()->numberBetween(10, 100),
            'low_stock_threshold' => 5,
            'description' => fake()->sentence(),
            'image_path' => null,
            'is_active' => true,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 2,
            'low_stock_threshold' => 5,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }
}
