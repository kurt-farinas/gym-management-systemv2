<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BodyProgressLog;
use App\Models\NutritionLog;
use App\Models\User;
use App\Models\WorkoutLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClientLogController extends Controller
{
    public function storeWorkoutLog(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'workout_plan_id' => ['nullable', 'exists:workout_plans,id'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'performed_at' => ['required', 'date'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $log = WorkoutLog::create($validated);

        return response()->json($log, 201);
    }

    public function storeNutritionLog(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'meal_name' => ['required', 'string', 'max:255'],
            'meal_id' => ['nullable', 'exists:meals,id'],
            'calories' => ['required', 'integer', 'min:0'],
            'protein_grams' => ['nullable', 'numeric', 'min:0'],
            'carbs_grams' => ['nullable', 'numeric', 'min:0'],
            'fat_grams' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'consumed_at' => ['required', 'date'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $log = NutritionLog::create($validated);

        return response()->json($log, 201);
    }

    public function storeBodyProgressLog(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'body_fat_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'chest_cm' => ['nullable', 'numeric', 'min:0'],
            'waist_cm' => ['nullable', 'numeric', 'min:0'],
            'hips_cm' => ['nullable', 'numeric', 'min:0'],
            'arms_cm' => ['nullable', 'numeric', 'min:0'],
            'thighs_cm' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'recorded_date' => ['required', 'date'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $log = BodyProgressLog::create($validated);

        return response()->json($log, 201);
    }

    public function getClientLogs(Request $request, User $client): JsonResponse
    {
        Gate::authorize('view', $client);

        return response()->json([
            'client_id' => $client->id,
            'client_name' => $client->name,
            'workout_logs' => $client->workoutLogs()->latest('performed_at')->take(20)->get(),
            'nutrition_logs' => $client->nutritionLogs()->latest('consumed_at')->take(20)->get(),
            'body_progress_logs' => $client->bodyProgressLogs()->latest('recorded_date')->take(20)->get(),
        ]);
    }
}
