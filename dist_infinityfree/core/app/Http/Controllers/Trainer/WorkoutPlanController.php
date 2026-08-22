<?php

declare(strict_types=1);

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WorkoutPlanController extends Controller
{
    public function index(Request $request): Response
    {
        $trainer = $request->user();

        $plans = WorkoutPlan::query()
            ->where('created_by_user_id', $trainer->id)
            ->with(['exercises.exercise', 'assignedClient:id,name'])
            ->latest()
            ->paginate(10);

        $exercises = Exercise::query()->orderBy('name')->get(['id', 'name', 'category', 'difficulty_level', 'equipment_needed']);
        $clients = User::query()
            ->where('role', 'client')
            ->where('assigned_trainer_id', $trainer->id)
            ->get(['id', 'name']);

        return Inertia::render('Trainer/WorkoutPlans/Index', [
            'plans' => $plans,
            'exercises' => $exercises,
            'clients' => $clients,
        ]);
    }
}
