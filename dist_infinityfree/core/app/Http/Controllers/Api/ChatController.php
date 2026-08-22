<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function threads(Request $request): JsonResponse
    {
        $user = $request->user();

        $threads = ChatThread::query()
            ->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne:id,name,role', 'userTwo:id,name,role', 'latestMessage'])
            ->latest('last_message_at')
            ->get();

        return response()->json($threads);
    }

    public function messages(Request $request, ChatThread $thread): JsonResponse
    {
        Gate::authorize('view', $thread);

        $messages = $thread->messages()
            ->with('sender:id,name')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient_id' => ['required', 'exists:users,id', 'different:'.$request->user()->id],
            'message' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,webp'],
        ]);

        $sender = $request->user();
        $recipientId = (int) $validated['recipient_id'];

        $thread = ChatThread::getOrCreateBetween($sender->id, $recipientId);

        $attachmentPath = null;
        $attachmentType = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat_attachments', 'local');
            $attachmentType = $file->getClientMimeType();
            $attachmentName = $file->getClientOriginalName();
        }

        $message = ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_user_id' => $sender->id,
            'message' => $validated['message'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'attachment_name' => $attachmentName,
            'is_read' => false,
        ]);

        $thread->update(['last_message_at' => now()]);

        return response()->json($message->load('sender:id,name'), 201);
    }

    public function downloadAttachment(Request $request, ChatMessage $message)
    {
        Gate::authorize('view', $message->thread);

        if (! $message->attachment_path || ! Storage::disk('local')->exists($message->attachment_path)) {
            abort(404, 'Attachment not found.');
        }

        return Storage::disk('local')->response(
            $message->attachment_path,
            $message->attachment_name,
            ['Content-Type' => $message->attachment_type ?? 'application/octet-stream']
        );
    }

    public function markAsRead(Request $request, ChatThread $thread): JsonResponse
    {
        Gate::authorize('view', $thread);

        $user = $request->user();

        $thread->messages()
            ->where('sender_user_id', '!=', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json(['message' => 'Messages marked as read.']);
    }
}
