<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpenseCategory>
 */
class ExpenseCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Utilities', 'Equipment Maintenance', 'Rent', 'Supplies', 'Marketing', 'Cleaning', 'Salaries']),
            'description' => fake()->sentence(),
        ];
    }
}
