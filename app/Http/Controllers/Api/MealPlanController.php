<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MealPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class MealPlanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', MealPlan::class);

        $user = $request->user();
        $query = MealPlan::with(['items.meal', 'assignedClient:id,name', 'createdBy:id,name']);

        if ($user->isTrainer()) {
            $query->where('created_by_user_id', $user->id);
        } elseif ($user->isClient()) {
            $query->where('assigned_client_id', $user->id);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', MealPlan::class);

        $validated = $request->validate([
            'assigned_client_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_daily_calories' => ['nullable', 'integer', 'min:0'],
            'target_protein_grams' => ['nullable', 'numeric', 'min:0'],
            'target_carbs_grams' => ['nullable', 'numeric', 'min:0'],
            'target_fat_grams' => ['nullable', 'numeric', 'min:0'],
            'is_template' => ['nullable', 'boolean'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.meal_id' => ['required', 'exists:meals,id'],
            'items.*.day_of_week' => ['required', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'items.*.meal_time' => ['required', 'in:breakfast,lunch,dinner,snack_1,snack_2,pre_workout,post_workout'],
            'items.*.portion_multiplier' => ['nullable', 'numeric', 'min:0.1'],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $creator = $request->user();

        $plan = DB::transaction(function () use ($validated, $creator) {
            $mealPlan = MealPlan::create([
                'assigned_client_id' => $validated['assigned_client_id'] ?? null,
                'created_by_user_id' => $creator->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'target_daily_calories' => $validated['target_daily_calories'] ?? null,
                'target_protein_grams' => $validated['target_protein_grams'] ?? null,
                'target_carbs_grams' => $validated['target_carbs_grams'] ?? null,
                'target_fat_grams' => $validated['target_fat_grams'] ?? null,
                'is_template' => $validated['is_template'] ?? false,
            ]);

            foreach ($validated['items'] as $itemData) {
                $mealPlan->items()->create([
                    'meal_id' => $itemData['meal_id'],
                    'day_of_week' => $itemData['day_of_week'],
                    'meal_time' => $itemData['meal_time'],
                    'portion_multiplier' => $itemData['portion_multiplier'] ?? 1.0,
                    'notes' => $itemData['notes'] ?? null,
                ]);
            }

            return $mealPlan;
        });

        return response()->json($plan->load('items.meal'), 201);
    }

    public function show(MealPlan $mealPlan): JsonResponse
    {
        Gate::authorize('view', $mealPlan);

        return response()->json($mealPlan->load(['items.meal', 'assignedClient:id,name', 'createdBy:id,name']));
    }

    public function update(Request $request, MealPlan $mealPlan): JsonResponse
    {
        Gate::authorize('update', $mealPlan);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_daily_calories' => ['nullable', 'integer', 'min:0'],
            'target_protein_grams' => ['nullable', 'numeric', 'min:0'],
            'target_carbs_grams' => ['nullable', 'numeric', 'min:0'],
            'target_fat_grams' => ['nullable', 'numeric', 'min:0'],
            'is_template' => ['nullable', 'boolean'],
        ]);

        $mealPlan->update($validated);

        return response()->json($mealPlan);
    }

    public function destroy(MealPlan $mealPlan): JsonResponse
    {
        Gate::authorize('delete', $mealPlan);

        $mealPlan->delete();

        return response()->json(['message' => 'Meal plan deleted successfully.']);
    }
}
