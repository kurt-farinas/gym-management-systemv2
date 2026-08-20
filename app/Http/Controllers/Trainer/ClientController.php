<?php

declare(strict_types=1);

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ClientController extends Controller
{
    public function index(Request $request): Response
    {
        $trainer = $request->user();

        $clients = User::query()
            ->where('assigned_trainer_id', $trainer->id)
            ->where('role', 'client')
            ->latest()
            ->paginate(15)
            ->through(fn (User $client) => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'phone' => $client->phone,
                'membership_status' => $client->membership_status,
                'membership_expires_at' => $client->membership_expires_at?->format('Y-m-d'),
                'health_conditions' => $client->health_conditions,
                'notes' => $client->notes,
            ]);

        return Inertia::render('Trainer/Clients/Index', [
            'clients' => $clients,
        ]);
    }

    public function show(Request $request, User $client): Response
    {
        Gate::authorize('view', $client);

        $client->load([
            'workoutLogs' => fn ($q) => $q->latest()->take(5),
            'nutritionLogs' => fn ($q) => $q->latest()->take(5),
            'bodyProgressLogs' => fn ($q) => $q->latest()->take(5),
        ]);

        return Inertia::render('Trainer/Clients/Show', [
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'phone' => $client->phone,
                'membership_status' => $client->membership_status,
                'membership_expires_at' => $client->membership_expires_at?->format('Y-m-d'),
                'emergency_contact_name' => $client->emergency_contact_name,
                'emergency_contact_phone' => $client->emergency_contact_phone,
                'health_conditions' => $client->health_conditions,
                'notes' => $client->notes,
                'workout_logs' => $client->workoutLogs,
                'nutrition_logs' => $client->nutritionLogs,
                'body_progress_logs' => $client->bodyProgressLogs,
            ],
        ]);
    }

    public function updateNotes(Request $request, User $client): RedirectResponse
    {
        Gate::authorize('update', $client);

        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
            'health_conditions' => ['nullable', 'string'],
        ]);

        $client->update($validated);

        return back()->with('success', 'Client notes updated successfully.');
    }
}
