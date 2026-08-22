<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ChatThread;
use App\Models\User;

class ChatThreadPolicy
{
    public function view(User $user, ChatThread $thread): bool
    {
        return $user->id === $thread->user_one_id || $user->id === $thread->user_two_id || $user->isAdmin();
    }

    public function sendMessage(User $user, ChatThread $thread): bool
    {
        return $user->id === $thread->user_one_id || $user->id === $thread->user_two_id;
    }
}
