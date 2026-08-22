<?php

declare(strict_types=1);

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use App\Models\MealPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MealPlanController extends Controller
{
    public function index(Request $request): Response
    {
        $trainer = $request->user();

        $plans = MealPlan::query()
            ->where('created_by_user_id', $trainer->id)
            ->with(['items.meal', 'assignedClient:id,name'])
            ->latest()
            ->paginate(10);

        $meals = Meal::query()->orderBy('name')->get(['id', 'name', 'calories', 'protein_grams', 'carbs_grams', 'fat_grams']);
        $clients = User::query()
            ->where('role', 'client')
            ->where('assigned_trainer_id', $trainer->id)
            ->get(['id', 'name']);

        return Inertia::render('Trainer/MealPlans/Index', [
            'plans' => $plans,
            'meals' => $meals,
            'clients' => $clients,
        ]);
    }
}
