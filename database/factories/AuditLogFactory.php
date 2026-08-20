<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->admin(),
            'action' => fake()->randomElement(['login', 'logout', 'user.created', 'user.deleted', 'sale.created', 'sale.voided', 'role.changed']),
            'auditable_type' => User::class,
            'auditable_id' => 1,
            'old_values' => ['status' => 'active'],
            'new_values' => ['status' => 'suspended'],
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'created_at' => now(),
        ];
    }
}
