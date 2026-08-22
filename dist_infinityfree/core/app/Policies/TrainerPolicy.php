<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class TrainerPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer', 'client'], true);
    }

    public function view(User $user, User $trainer): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $trainer): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $trainer->id;
    }

    public function delete(User $user, User $trainer): Response
    {
        if (! $user->isAdmin()) {
            return Response::deny('Only administrators can delete trainers.');
        }

        if ($user->id === $trainer->id) {
            return Response::deny('You cannot delete your own account.');
        }

        if ($trainer->role !== 'trainer') {
            return Response::deny('Target user is not a trainer.');
        }

        // Rule: soft-deleting a trainer must be blocked if they have active clients (assigned_trainer_id)
        $hasClients = $trainer->assignedClients()->exists();
        if ($hasClients) {
            return Response::deny('Cannot delete trainer with assigned clients. Reassign clients to another active trainer first.');
        }

        // Rule: soft-deleting a trainer must be blocked if they have any unconfirmed/confirmed future bookings
        $hasFutureBookings = $trainer->trainerBookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('ends_at', '>=', now())
            ->exists();

        if ($hasFutureBookings) {
            return Response::deny('Cannot delete trainer with active or upcoming bookings. Cancel or reassign bookings first.');
        }

        return Response::allow();
    }
}
