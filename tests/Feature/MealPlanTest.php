<?php

declare(strict_types=1);

use App\Models\Meal;
use App\Models\MealPlan;
use App\Models\MealPlanItem;
use App\Models\User;

test('trainer can create normalized meal plan with relational items', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create(['assigned_trainer_id' => $trainer->id]);
    $meal1 = Meal::factory()->create(['name' => 'Oatmeal & Protein Shake', 'calories' => 450]);
    $meal2 = Meal::factory()->create(['name' => 'Grilled Chicken & Rice', 'calories' => 600]);

    $response = $this->actingAs($trainer)->postJson('/api/meal-plans', [
        'assigned_client_id' => $client->id,
        'title' => 'Cutting Phase 2200 kcal',
        'target_daily_calories' => 2200,
        'target_protein_grams' => 180,
        'target_carbs_grams' => 200,
        'target_fat_grams' => 60,
        'items' => [
            [
                'meal_id' => $meal1->id,
                'day_of_week' => 'monday',
                'meal_time' => 'breakfast',
                'portion_multiplier' => 1.0,
            ],
            [
                'meal_id' => $meal2->id,
                'day_of_week' => 'monday',
                'meal_time' => 'lunch',
                'portion_multiplier' => 1.5,
            ],
        ],
    ]);

    $response->assertCreated();

    $plan = MealPlan::latest()->first();
    expect($plan->title)->toBe('Cutting Phase 2200 kcal')
        ->and($plan->assigned_client_id)->toBe($client->id);

    expect(MealPlanItem::where('meal_plan_id', $plan->id)->count())->toBe(2);
    $item1 = MealPlanItem::where('meal_plan_id', $plan->id)->first();
    expect($item1->meal_id)->toBe($meal1->id)
        ->and($item1->meal_time)->toBe('breakfast');
});

test('trainer B cannot update or delete meal plan created by trainer A (403)', function () {
    $trainerA = User::factory()->trainer()->create();
    $trainerB = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    $plan = MealPlan::factory()->create([
        'created_by_user_id' => $trainerA->id,
        'assigned_client_id' => $client->id,
        'title' => 'Trainer A Original Diet',
    ]);

    // Trainer B attempts to update
    $updateResponse = $this->actingAs($trainerB)->putJson("/api/meal-plans/{$plan->id}", [
        'title' => 'Tampered Diet Title',
    ]);
    $updateResponse->assertForbidden();

    // Trainer B attempts to delete
    $deleteResponse = $this->actingAs($trainerB)->deleteJson("/api/meal-plans/{$plan->id}");
    $deleteResponse->assertForbidden();
});
