<?php

declare(strict_types=1);

use App\Models\BodyProgressLog;
use App\Models\NutritionLog;
use App\Models\User;
use App\Models\WorkoutLog;

test('client can create workout logs, nutrition logs, and body progress logs', function () {
    $client = User::factory()->client()->create();

    // Log workout
    $workoutRes = $this->actingAs($client)->postJson('/api/logs/workouts', [
        'title' => 'Leg Day Squats & Lunges',
        'duration_minutes' => 65,
        'performed_at' => '2026-08-21 09:00:00',
    ]);
    $workoutRes->assertCreated();
    expect(WorkoutLog::where('user_id', $client->id)->count())->toBe(1);

    // Log nutrition
    $nutritionRes = $this->actingAs($client)->postJson('/api/logs/nutrition', [
        'meal_name' => 'Chicken Breast with Brown Rice',
        'calories' => 550,
        'protein_grams' => 52.0,
        'carbs_grams' => 48.0,
        'fat_grams' => 8.5,
        'consumed_at' => '2026-08-21 13:00:00',
    ]);
    $nutritionRes->assertCreated();
    expect(NutritionLog::where('user_id', $client->id)->count())->toBe(1);

    // Log body progress
    $bodyRes = $this->actingAs($client)->postJson('/api/logs/body-progress', [
        'weight_kg' => 78.5,
        'body_fat_percentage' => 14.2,
        'chest_cm' => 102.0,
        'waist_cm' => 82.0,
        'recorded_date' => '2026-08-21',
    ]);
    $bodyRes->assertCreated();
    expect(BodyProgressLog::where('user_id', $client->id)->count())->toBe(1);
});

test('assigned trainer can view client logs but unassigned trainer cannot (403)', function () {
    $trainerAssigned = User::factory()->trainer()->create();
    $trainerOther = User::factory()->trainer()->create();
    $client = User::factory()->client()->create(['assigned_trainer_id' => $trainerAssigned->id]);

    WorkoutLog::factory()->create(['user_id' => $client->id, 'performed_at' => now()]);

    // Assigned trainer can view
    $responseAssigned = $this->actingAs($trainerAssigned)->getJson("/api/clients/{$client->id}/logs");
    $responseAssigned->assertOk();

    // Unassigned trainer is forbidden
    $responseOther = $this->actingAs($trainerOther)->getJson("/api/clients/{$client->id}/logs");
    $responseOther->assertForbidden();
});
