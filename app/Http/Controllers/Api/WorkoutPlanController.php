<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class WorkoutPlanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', WorkoutPlan::class);

        $user = $request->user();
        $query = WorkoutPlan::with(['exercises.exercise', 'assignedClient:id,name', 'createdBy:id,name']);

        if ($user->isTrainer()) {
            $query->where('created_by_user_id', $user->id);
        } elseif ($user->isClient()) {
            $query->where('assigned_client_id', $user->id);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', WorkoutPlan::class);

        $validated = $request->validate([
            'assigned_client_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'difficulty_level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'days_per_week' => ['nullable', 'integer', 'min:1', 'max:7'],
            'is_template' => ['nullable', 'boolean'],
            'exercises' => ['required', 'array', 'min:1'],
            'exercises.*.exercise_id' => ['required', 'exists:exercises,id'],
            'exercises.*.day_of_week' => ['required', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'exercises.*.sets' => ['required', 'integer', 'min:1'],
            'exercises.*.reps' => ['required', 'string', 'max:50'],
            'exercises.*.rest_seconds' => ['nullable', 'integer', 'min:0'],
            'exercises.*.order' => ['nullable', 'integer', 'min:1'],
            'exercises.*.target_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'exercises.*.notes' => ['nullable', 'string'],
        ]);

        $creator = $request->user();

        $plan = DB::transaction(function () use ($validated, $creator) {
            $workoutPlan = WorkoutPlan::create([
                'assigned_client_id' => $validated['assigned_client_id'] ?? null,
                'created_by_user_id' => $creator->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'difficulty_level' => $validated['difficulty_level'] ?? 'intermediate',
                'days_per_week' => $validated['days_per_week'] ?? 3,
                'is_template' => $validated['is_template'] ?? false,
            ]);

            foreach ($validated['exercises'] as $index => $exerciseData) {
                $workoutPlan->exercises()->create([
                    'exercise_id' => $exerciseData['exercise_id'],
                    'day_of_week' => $exerciseData['day_of_week'],
                    'sets' => $exerciseData['sets'],
                    'reps' => $exerciseData['reps'],
                    'rest_seconds' => $exerciseData['rest_seconds'] ?? 60,
                    'order' => $exerciseData['order'] ?? ($index + 1),
                    'target_weight_kg' => $exerciseData['target_weight_kg'] ?? null,
                    'notes' => $exerciseData['notes'] ?? null,
                ]);
            }

            return $workoutPlan;
        });

        return response()->json($plan->load('exercises.exercise'), 201);
    }

    public function show(WorkoutPlan $workoutPlan): JsonResponse
    {
        Gate::authorize('view', $workoutPlan);

        return response()->json($workoutPlan->load(['exercises.exercise', 'assignedClient:id,name', 'createdBy:id,name']));
    }

    public function update(Request $request, WorkoutPlan $workoutPlan): JsonResponse
    {
        Gate::authorize('update', $workoutPlan);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'difficulty_level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'days_per_week' => ['nullable', 'integer', 'min:1', 'max:7'],
            'is_template' => ['nullable', 'boolean'],
        ]);

        $workoutPlan->update($validated);

        return response()->json($workoutPlan);
    }

    public function destroy(WorkoutPlan $workoutPlan): JsonResponse
    {
        Gate::authorize('delete', $workoutPlan);

        $workoutPlan->delete();

        return response()->json(['message' => 'Workout plan deleted successfully.']);
    }
}
