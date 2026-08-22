<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLog::create([
            'user_id' => auth()->id() ?? $user->id,
            'action' => 'user.created',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'old_values' => null,
            'new_values' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(User $user): void
    {
        if ($user->wasChanged('role')) {
            AuditLog::create([
                'user_id' => auth()->id() ?? $user->id,
                'action' => 'role.changed',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => ['role' => $user->getOriginal('role')],
                'new_values' => ['role' => $user->role],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        if ($user->wasChanged('status')) {
            AuditLog::create([
                'user_id' => auth()->id() ?? $user->id,
                'action' => 'user.status_changed',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'old_values' => ['status' => $user->getOriginal('status')],
                'new_values' => ['status' => $user->status],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    public function deleted(User $user): void
    {
        AuditLog::create([
            'user_id' => auth()->id() ?? $user->id,
            'action' => 'user.deleted',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'old_values' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
            ],
            'new_values' => null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
