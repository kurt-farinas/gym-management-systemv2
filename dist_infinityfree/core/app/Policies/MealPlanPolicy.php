<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MealPlan;
use App\Models\User;

class MealPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MealPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id || $plan->assigned_client_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function update(User $user, MealPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id;
    }

    public function delete(User $user, MealPlan $plan): bool
    {
        return $user->isAdmin() || $plan->created_by_user_id === $user->id;
    }
}
