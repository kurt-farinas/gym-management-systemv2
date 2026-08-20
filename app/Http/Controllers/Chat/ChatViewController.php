<?php

declare(strict_types=1);

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ChatViewController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $threads = ChatThread::query()
            ->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne:id,name,role', 'userTwo:id,name,role', 'latestMessage'])
            ->latest('last_message_at')
            ->get();

        // Available contacts to start conversation with
        $contacts = User::query()
            ->where('id', '!=', $user->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return Inertia::render('Chat/Index', [
            'threads' => $threads,
            'contacts' => $contacts,
        ]);
    }
}
