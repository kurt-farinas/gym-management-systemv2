<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_user_id' => User::factory()->admin(),
            'title' => fake()->sentence(4),
            'content' => fake()->paragraphs(2, true),
            'target_role' => 'all',
            'is_pinned' => false,
            'published_at' => now(),
            'expires_at' => now()->addMonth(),
        ];
    }
}
