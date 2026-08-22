<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChatThread>
 */
class ChatThreadFactory extends Factory
{
    public function definition(): array
    {
        $u1 = User::factory()->create();
        $u2 = User::factory()->create();

        $userOneId = min($u1->id, $u2->id);
        $userTwoId = max($u1->id, $u2->id);

        return [
            'user_one_id' => $userOneId,
            'user_two_id' => $userTwoId,
            'last_message_at' => now(),
        ];
    }
}
