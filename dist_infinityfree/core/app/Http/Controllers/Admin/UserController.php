<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        $query = User::query()->with('assignedTrainer:id,name');

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'status' => $u->status,
                'phone' => $u->phone,
                'membership_type' => $u->membership_type,
                'membership_status' => $u->membership_status,
                'membership_expires_at' => $u->membership_expires_at?->format('Y-m-d'),
                'assigned_trainer' => $u->assignedTrainer ? [
                    'id' => $u->assignedTrainer->id,
                    'name' => $u->assignedTrainer->name,
                ] : null,
                'created_at' => $u->created_at->format('Y-m-d'),
            ]);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', User::class);

        $trainers = User::query()
            ->where('role', 'trainer')
            ->where('status', 'active')
            ->select(['id', 'name', 'specialization'])
            ->get();

        return Inertia::render('Admin/Users/Create', [
            'trainers' => $trainers,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        if ($validated['role'] === 'client' && empty($validated['qr_code_token'])) {
            $validated['qr_code_token'] = Str::random(64);
        }

        $user = User::create($validated);

        // Auto-create user settings
        $user->settings()->create();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} created successfully.");
    }

    public function edit(User $user): Response
    {
        Gate::authorize('update', $user);

        $trainers = User::query()
            ->where('role', 'trainer')
            ->where('status', 'active')
            ->select(['id', 'name', 'specialization'])
            ->get();

        return Inertia::render('Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'phone' => $user->phone,
                'membership_type' => $user->membership_type,
                'membership_status' => $user->membership_status,
                'membership_expires_at' => $user->membership_expires_at?->format('Y-m-d'),
                'assigned_trainer_id' => $user->assigned_trainer_id,
                'emergency_contact_name' => $user->emergency_contact_name,
                'emergency_contact_phone' => $user->emergency_contact_phone,
                'health_conditions' => $user->health_conditions,
                'notes' => $user->notes,
                'specialization' => $user->specialization,
                'bio' => $user->bio,
            ],
            'trainers' => $trainers,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validated();

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} updated successfully.");
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} deleted successfully.");
    }
}
