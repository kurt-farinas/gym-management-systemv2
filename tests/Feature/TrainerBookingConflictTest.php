<?php

declare(strict_types=1);

use App\Models\TrainerBooking;
use App\Models\User;

test('booking succeeds when neither trainer nor client has overlapping bookings', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    $response = $this->actingAs($client)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainer->id,
        'starts_at' => '2026-08-25 10:00:00',
        'ends_at' => '2026-08-25 11:00:00',
        'session_type' => 'personal_training',
    ]);

    $response->assertCreated();
    expect(TrainerBooking::where('trainer_user_id', $trainer->id)->count())->toBe(1);
});

test('booking fails if trainer has an overlapping booking', function () {
    $trainer = User::factory()->trainer()->create();
    $clientA = User::factory()->client()->create();
    $clientB = User::factory()->client()->create();

    // Client A books Trainer for 10:00 - 11:00
    TrainerBooking::factory()->create([
        'trainer_user_id' => $trainer->id,
        'client_user_id' => $clientA->id,
        'starts_at' => '2026-08-25 10:00:00',
        'ends_at' => '2026-08-25 11:00:00',
        'status' => 'confirmed',
    ]);

    // Client B attempts to book Trainer for 10:30 - 11:30 (overlap)
    $response = $this->actingAs($clientB)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainer->id,
        'starts_at' => '2026-08-25 10:30:00',
        'ends_at' => '2026-08-25 11:30:00',
        'session_type' => 'personal_training',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['starts_at']);

    expect(TrainerBooking::where('client_user_id', $clientB->id)->count())->toBe(0);
});

test('booking fails if client has an overlapping booking with another trainer', function () {
    $trainerA = User::factory()->trainer()->create();
    $trainerB = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    // Client books Trainer A for 14:00 - 15:00
    TrainerBooking::factory()->create([
        'trainer_user_id' => $trainerA->id,
        'client_user_id' => $client->id,
        'starts_at' => '2026-08-25 14:00:00',
        'ends_at' => '2026-08-25 15:00:00',
        'status' => 'confirmed',
    ]);

    // Client attempts to book Trainer B for 14:15 - 15:15 (client-side overlap)
    $response = $this->actingAs($client)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainerB->id,
        'starts_at' => '2026-08-25 14:15:00',
        'ends_at' => '2026-08-25 15:15:00',
        'session_type' => 'personal_training',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['starts_at']);

    expect(TrainerBooking::where('trainer_user_id', $trainerB->id)->count())->toBe(0);
});

test('cancelled or rejected bookings do not block new booking at same time', function () {
    $trainer = User::factory()->trainer()->create();
    $clientA = User::factory()->client()->create();
    $clientB = User::factory()->client()->create();

    // Cancelled booking
    TrainerBooking::factory()->create([
        'trainer_user_id' => $trainer->id,
        'client_user_id' => $clientA->id,
        'starts_at' => '2026-08-25 16:00:00',
        'ends_at' => '2026-08-25 17:00:00',
        'status' => 'cancelled',
    ]);

    $response = $this->actingAs($clientB)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainer->id,
        'starts_at' => '2026-08-25 16:00:00',
        'ends_at' => '2026-08-25 17:00:00',
        'session_type' => 'personal_training',
    ]);

    $response->assertCreated();
});

test('trainer availability endpoint returns free slots for given date', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    TrainerBooking::factory()->create([
        'trainer_user_id' => $trainer->id,
        'client_user_id' => $client->id,
        'starts_at' => '2026-08-25 09:00:00',
        'ends_at' => '2026-08-25 10:00:00',
        'status' => 'confirmed',
    ]);

    $response = $this->actingAs($client)->getJson("/api/trainers/{$trainer->id}/availability?date=2026-08-25");
    $response->assertOk();

    $data = $response->json();
    expect($data['busy_slots'])->toHaveCount(1)
        ->and($data['busy_slots'][0]['starts_at'])->toBe('2026-08-25 09:00:00');
});
