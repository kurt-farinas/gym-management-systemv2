<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Equipment;
use App\Models\User;

class EquipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function view(User $user, Equipment $equipment): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Equipment $equipment): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Equipment $equipment): bool
    {
        return $user->isAdmin();
    }
}
