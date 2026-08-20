<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isTrainer()) {
            return $model->id === $user->id || $model->assigned_trainer_id === $user->id;
        }

        return $model->id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isTrainer()) {
            return $model->id === $user->id || $model->assigned_trainer_id === $user->id;
        }

        return $model->id === $user->id;
    }

    public function delete(User $user, User $model): Response
    {
        if (! $user->isAdmin()) {
            return Response::deny('Only administrators can delete users.');
        }

        if ($user->id === $model->id) {
            return Response::deny('You cannot delete your own account.');
        }

        if ($model->role === 'trainer') {
            if ($model->assignedClients()->exists()) {
                return Response::deny('Cannot delete trainer with assigned clients. Reassign clients to another active trainer first.');
            }

            if ($model->trainerBookings()
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('ends_at', '>=', now())
                ->exists()) {
                return Response::deny('Cannot delete trainer with active or upcoming bookings. Cancel or reassign bookings first.');
            }
        }

        return Response::allow();
    }

    public function restore(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $user->isAdmin();
    }
}
