<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TrainerBooking;
use App\Models\User;

class TrainerBookingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, TrainerBooking $booking): bool
    {
        return $user->isAdmin() || $booking->trainer_user_id === $user->id || $booking->client_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer', 'client'], true);
    }

    public function update(User $user, TrainerBooking $booking): bool
    {
        return $user->isAdmin() || $booking->trainer_user_id === $user->id || $booking->client_user_id === $user->id;
    }

    public function delete(User $user, TrainerBooking $booking): bool
    {
        return $user->isAdmin() || $booking->trainer_user_id === $user->id || $booking->client_user_id === $user->id;
    }
}
