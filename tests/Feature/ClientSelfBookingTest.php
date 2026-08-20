<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\TrainerBooking;
use App\Models\User;

test('client can view self booking portal and assigned trainer info', function () {
    $trainer = User::factory()->trainer()->create([
        'name' => 'Coach Alex',
        'specialization' => 'Strength & Hypertrophy',
    ]);
    $client = User::factory()->client()->create([
        'assigned_trainer_id' => $trainer->id,
    ]);

    $response = $this->actingAs($client)->get('/client/bookings');

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('Client/Bookings')
        ->has('bookings')
        ->where('assignedTrainer.name', 'Coach Alex')
        ->has('availableTrainers')
    );
});

test('client can book an available time slot with trainer', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create([
        'assigned_trainer_id' => $trainer->id,
    ]);

    $startsAt = now()->addDays(2)->setHour(10)->setMinute(0)->setSecond(0)->format('Y-m-d H:i:s');
    $endsAt = now()->addDays(2)->setHour(11)->setMinute(0)->setSecond(0)->format('Y-m-d H:i:s');

    $response = $this->actingAs($client)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainer->id,
        'starts_at' => $startsAt,
        'ends_at' => $endsAt,
        'session_type' => 'personal_training',
        'notes' => 'Bench press bar path check',
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('trainer_bookings', [
        'trainer_user_id' => $trainer->id,
        'client_user_id' => $client->id,
        'starts_at' => $startsAt,
        'ends_at' => $endsAt,
        'session_type' => 'personal_training',
        'status' => 'pending',
    ]);
});

test('client booking fails if trainer already booked during requested time slot', function () {
    $trainer = User::factory()->trainer()->create();
    $client1 = User::factory()->client()->create();
    $client2 = User::factory()->client()->create();

    $startsAt = now()->addDays(2)->setHour(14)->setMinute(0)->setSecond(0);
    $endsAt = now()->addDays(2)->setHour(15)->setMinute(0)->setSecond(0);

    // Existing confirmed booking for client1
    TrainerBooking::create([
        'trainer_user_id' => $trainer->id,
        'client_user_id' => $client1->id,
        'starts_at' => $startsAt,
        'ends_at' => $endsAt,
        'session_type' => 'personal_training',
        'status' => 'confirmed',
    ]);

    // Client2 attempts to book same slot
    $response = $this->actingAs($client2)->postJson('/api/trainer-bookings', [
        'trainer_user_id' => $trainer->id,
        'starts_at' => $startsAt->format('Y-m-d H:i:s'),
        'ends_at' => $endsAt->format('Y-m-d H:i:s'),
        'session_type' => 'personal_training',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors('starts_at');
});
