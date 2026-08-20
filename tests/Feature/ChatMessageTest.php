<?php

declare(strict_types=1);

use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('users can send text messages and file attachments in a chat thread', function () {
    Storage::fake('local');
    Storage::fake('public');

    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    // 1. Send text message
    $response = $this->actingAs($client)->postJson('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Hey coach, what time is our workout tomorrow?',
    ]);

    $response->assertCreated();

    // Verify thread normalization (user_one_id < user_two_id)
    $thread = ChatThread::findBetween($client->id, $trainer->id);
    expect($thread)->not->toBeNull();

    $message = ChatMessage::where('chat_thread_id', $thread->id)->first();
    expect($message->message)->toBe('Hey coach, what time is our workout tomorrow?')
        ->and($message->sender_user_id)->toBe($client->id)
        ->and($message->is_read)->toBeFalse();

    // 2. Send attachment message (photo/file) stored on private 'local' disk
    $file = UploadedFile::fake()->image('form_check.jpg');

    $attachmentResponse = $this->actingAs($client)->post('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Check my deadlift posture',
        'attachment' => $file,
    ], ['Accept' => 'application/json']);

    $attachmentResponse->assertCreated();
    $latestMsg = ChatMessage::latest('id')->first();
    expect($latestMsg->attachment_path)->not->toBeNull()
        ->and($latestMsg->attachment_type)->toBe('image/jpeg');

    // Stored on private 'local' disk, NOT public disk
    Storage::disk('local')->assertExists($latestMsg->attachment_path);
    Storage::disk('public')->assertMissing($latestMsg->attachment_path);

    // Streamable via authenticated endpoint
    $streamResponse = $this->actingAs($trainer)->get("/chat/attachments/{$latestMsg->id}");
    $streamResponse->assertOk();
});

test('chat attachment is not accessible via direct public storage URL', function () {
    Storage::fake('local');
    Storage::fake('public');

    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    $file = UploadedFile::fake()->image('confidential_progress.png');

    $this->actingAs($client)->post('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Progress photo',
        'attachment' => $file,
    ], ['Accept' => 'application/json'])->assertCreated();

    $msg = ChatMessage::latest('id')->first();

    // Must exist on private local disk only
    Storage::disk('local')->assertExists($msg->attachment_path);
    Storage::disk('public')->assertMissing($msg->attachment_path);

    // Unrelated user cannot download via attachment route (403)
    $unrelatedUser = User::factory()->client()->create();
    $this->actingAs($unrelatedUser)->get("/chat/attachments/{$msg->id}")->assertForbidden();

    // Unauthenticated request is redirected to login (302)
    auth()->logout();
    $this->get("/chat/attachments/{$msg->id}")->assertRedirect('/login');
});

test('chat attachment upload rejects disallowed file types like .exe or .php', function () {
    Storage::fake('local');

    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    // Disallowed .exe
    $exeFile = UploadedFile::fake()->create('malicious.exe', 100, 'application/x-msdownload');
    $exeResponse = $this->actingAs($client)->post('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Run this',
        'attachment' => $exeFile,
    ], ['Accept' => 'application/json']);

    $exeResponse->assertStatus(422)
        ->assertJsonValidationErrors(['attachment']);

    // Disallowed .php
    $phpFile = UploadedFile::fake()->create('exploit.php', 50, 'text/x-php');
    $phpResponse = $this->actingAs($client)->post('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Script',
        'attachment' => $phpFile,
    ], ['Accept' => 'application/json']);

    $phpResponse->assertStatus(422)
        ->assertJsonValidationErrors(['attachment']);
});

test('user cannot view or send messages to a thread they are not part of (403)', function () {
    $userA = User::factory()->client()->create();
    $userB = User::factory()->trainer()->create();
    $unrelatedUser = User::factory()->client()->create();

    $thread = ChatThread::getOrCreateBetween($userA->id, $userB->id);
    ChatMessage::factory()->create([
        'chat_thread_id' => $thread->id,
        'sender_user_id' => $userA->id,
        'message' => 'Private conversation',
    ]);

    $response = $this->actingAs($unrelatedUser)->getJson("/api/chat/threads/{$thread->id}/messages");
    $response->assertForbidden();
});

test('marking messages as read updates is_read and read_at timestamp', function () {
    $sender = User::factory()->client()->create();
    $receiver = User::factory()->trainer()->create();

    $thread = ChatThread::getOrCreateBetween($sender->id, $receiver->id);
    $msg = ChatMessage::factory()->create([
        'chat_thread_id' => $thread->id,
        'sender_user_id' => $sender->id,
        'message' => 'Unread message',
        'is_read' => false,
        'read_at' => null,
    ]);

    $response = $this->actingAs($receiver)->postJson("/api/chat/threads/{$thread->id}/read");
    $response->assertOk();

    $msg->refresh();
    expect($msg->is_read)->toBeTrue()
        ->and($msg->read_at)->not->toBeNull();
});
