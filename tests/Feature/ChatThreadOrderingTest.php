<?php

declare(strict_types=1);

use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Database\QueryException;

test('chat thread lookup and creation always normalizes user_one_id < user_two_id regardless of caller argument order', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $minId = min($userA->id, $userB->id);
    $maxId = max($userA->id, $userB->id);

    // Call with (userA, userB)
    $thread1 = ChatThread::findOrCreateBetween($userA->id, $userB->id);
    expect($thread1->user_one_id)->toBe($minId)
        ->and($thread1->user_two_id)->toBe($maxId);

    // Call with inverted arguments (userB, userA)
    $thread2 = ChatThread::findOrCreateBetween($userB->id, $userA->id);
    expect($thread2->id)->toBe($thread1->id)
        ->and($thread2->user_one_id)->toBe($minId)
        ->and($thread2->user_two_id)->toBe($maxId);

    expect(ChatThread::count())->toBe(1);
});

test('chat thread model creating hook swaps inverted IDs automatically', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $higherId = max($userA->id, $userB->id);
    $lowerId = min($userA->id, $userB->id);

    // Explicitly create with inverted IDs
    $thread = ChatThread::create([
        'user_one_id' => $higherId,
        'user_two_id' => $lowerId,
    ]);

    expect($thread->user_one_id)->toBe($lowerId)
        ->and($thread->user_two_id)->toBe($higherId);
});

test('chat thread rejects self-chat at model level', function () {
    $user = User::factory()->create();

    expect(fn () => ChatThread::findOrCreateBetween($user->id, $user->id))
        ->toThrow(InvalidArgumentException::class);
});

test('database rejects duplicate chat thread with same user_one_id and user_two_id', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $minId = min($userA->id, $userB->id);
    $maxId = max($userA->id, $userB->id);

    // Insert directly bypassing model event to test DB unique index
    ChatThread::insert([
        'user_one_id' => $minId,
        'user_two_id' => $maxId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(fn () => ChatThread::insert([
        'user_one_id' => $minId,
        'user_two_id' => $maxId,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});
