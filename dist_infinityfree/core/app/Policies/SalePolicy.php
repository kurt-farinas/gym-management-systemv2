<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Sale $sale): bool
    {
        return $user->isAdmin() || $sale->cashier_user_id === $user->id || $sale->customer_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'trainer'], true);
    }

    public function update(User $user, Sale $sale): bool
    {
        return false;
    }

    public function void(User $user, Sale $sale): Response
    {
        if (! $user->isAdmin()) {
            return Response::deny('Only administrators can void or refund sales.');
        }

        if ($sale->status === 'voided') {
            return Response::deny('This sale is already voided.');
        }

        return Response::allow();
    }

    public function delete(User $user, Sale $sale): bool
    {
        return false;
    }
}
