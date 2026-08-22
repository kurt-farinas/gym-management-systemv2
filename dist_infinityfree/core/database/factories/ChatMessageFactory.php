<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ChatMessage;
use App\Models\ChatThread;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChatMessage>
 */
class ChatMessageFactory extends Factory
{
    public function definition(): array
    {
        $thread = ChatThread::factory()->create();

        return [
            'chat_thread_id' => $thread->id,
            'sender_user_id' => $thread->user_one_id,
            'message' => fake()->sentence(),
            'attachment_path' => null,
            'attachment_type' => null,
            'attachment_name' => null,
            'is_read' => false,
            'read_at' => null,
        ];
    }
}
