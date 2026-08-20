<?php

declare(strict_types=1);

use App\Models\TrainerBooking;
use App\Models\User;

test('admin can delete a trainer with no clients and no future bookings', function () {
    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->trainer()->create();

    $response = $this->actingAs($admin)->delete("/admin/users/{$trainer->id}");

    $response->assertRedirect('/admin/users');
    $this->assertSoftDeleted('users', ['id' => $trainer->id]);
});

test('trainer deletion is blocked if trainer has assigned clients', function () {
    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->trainer()->create();

    // Assign a client to the trainer
    User::factory()->client()->create([
        'assigned_trainer_id' => $trainer->id,
    ]);

    $response = $this->actingAs($admin)->delete("/admin/users/{$trainer->id}");

    $response->assertForbidden();
    $this->assertNotSoftDeleted('users', ['id' => $trainer->id]);
});

test('trainer deletion is blocked if trainer has future bookings', function () {
    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->trainer()->create();

    // Create a future booking
    TrainerBooking::factory()->create([
        'trainer_user_id' => $trainer->id,
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(2)->addHour(),
        'status' => 'confirmed',
    ]);

    $response = $this->actingAs($admin)->delete("/admin/users/{$trainer->id}");

    $response->assertForbidden();
    $this->assertNotSoftDeleted('users', ['id' => $trainer->id]);
});

test('admin cannot delete their own account', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->delete("/admin/users/{$admin->id}");

    $response->assertForbidden();
    $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
});
