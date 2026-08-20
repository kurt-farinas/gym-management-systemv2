<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Str;

test('user can fetch unread notifications and mark them as read', function () {
    $user = User::factory()->client()->create();

    // Create a mock notification
    $user->notifications()->create([
        'id' => Str::uuid()->toString(),
        'type' => 'App\Notifications\BookingConfirmedNotification',
        'data' => [
            'title' => 'Session Confirmed',
            'message' => 'Your personal training session for Aug 25 is confirmed.',
        ],
        'read_at' => null,
    ]);

    expect($user->unreadNotifications()->count())->toBe(1);

    // Fetch unread notifications
    $response = $this->actingAs($user)->getJson('/api/notifications');
    $response->assertOk();
    expect($response->json('unread_count'))->toBe(1);

    // Mark as read
    $notification = $user->unreadNotifications()->first();
    $markResponse = $this->actingAs($user)->postJson("/api/notifications/{$notification->id}/read");
    $markResponse->assertOk();

    expect($user->unreadNotifications()->count())->toBe(0);
});
