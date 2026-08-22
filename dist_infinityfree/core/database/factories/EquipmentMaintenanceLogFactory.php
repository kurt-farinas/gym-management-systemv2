<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\EquipmentMaintenanceLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EquipmentMaintenanceLog>
 */
class EquipmentMaintenanceLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'equipment_id' => Equipment::factory(),
            'performed_by_user_id' => User::factory()->admin(),
            'maintenance_type' => fake()->randomElement(['routine', 'repair', 'inspection', 'emergency']),
            'description' => fake()->sentence(),
            'cost' => fake()->randomFloat(2, 20, 300),
            'performed_at' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
        ];
    }
}
