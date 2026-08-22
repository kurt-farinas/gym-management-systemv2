<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\WorkoutPlan;

class WorkoutPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, WorkoutPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id || $plan->assigned_client_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function update(User $user, WorkoutPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id;
    }

    public function delete(User $user, WorkoutPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id;
    }
}
