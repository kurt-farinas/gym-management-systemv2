<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MealPlan;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WorkoutController extends Controller
{
    public function index(Request $request): Response
    {
        $client = $request->user();

        $workoutPlans = WorkoutPlan::query()
            ->where('assigned_client_id', $client->id)
            ->with(['exercises.exercise', 'createdBy:id,name'])
            ->latest()
            ->get();

        $mealPlans = MealPlan::query()
            ->where('assigned_client_id', $client->id)
            ->with(['items.meal', 'createdBy:id,name'])
            ->latest()
            ->get();

        return Inertia::render('Client/Workouts', [
            'workoutPlans' => $workoutPlans,
            'mealPlans' => $mealPlans,
        ]);
    }
}
