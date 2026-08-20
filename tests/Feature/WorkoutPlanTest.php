<?php

declare(strict_types=1);

use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutPlan;
use App\Models\WorkoutPlanExercise;

test('trainer can create normalized workout plan with routines and exercises', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create(['assigned_trainer_id' => $trainer->id]);
    $exercise1 = Exercise::factory()->create(['name' => 'Barbell Bench Press']);
    $exercise2 = Exercise::factory()->create(['name' => 'Incline Dumbbell Fly']);

    $response = $this->actingAs($trainer)->postJson('/api/workout-plans', [
        'assigned_client_id' => $client->id,
        'title' => 'Chest Hypertrophy 4-Week',
        'difficulty_level' => 'intermediate',
        'days_per_week' => 3,
        'exercises' => [
            [
                'exercise_id' => $exercise1->id,
                'day_of_week' => 'monday',
                'sets' => 4,
                'reps' => '8-10',
                'rest_seconds' => 90,
                'order' => 1,
            ],
            [
                'exercise_id' => $exercise2->id,
                'day_of_week' => 'wednesday',
                'sets' => 3,
                'reps' => '12-15',
                'rest_seconds' => 60,
                'order' => 2,
            ],
        ],
    ]);

    $response->assertCreated();

    // Verify relational normalization
    $plan = WorkoutPlan::latest()->first();
    expect($plan->title)->toBe('Chest Hypertrophy 4-Week')
        ->and($plan->assigned_client_id)->toBe($client->id)
        ->and($plan->created_by_user_id)->toBe($trainer->id);

    expect(WorkoutPlanExercise::where('workout_plan_id', $plan->id)->count())->toBe(2);
    $item = WorkoutPlanExercise::where('workout_plan_id', $plan->id)->first();
    expect($item->exercise_id)->toBe($exercise1->id)
        ->and($item->sets)->toBe(4);
});

test('trainer B cannot update workout plan created by trainer A (403)', function () {
    $trainerA = User::factory()->trainer()->create();
    $trainerB = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    $plan = WorkoutPlan::factory()->create([
        'created_by_user_id' => $trainerA->id,
        'assigned_client_id' => $client->id,
    ]);

    $response = $this->actingAs($trainerB)->putJson("/api/workout-plans/{$plan->id}", [
        'title' => 'Hacked Plan Name',
    ]);

    $response->assertForbidden();
});
