<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Logout;

class LogSuccessfulLogout
{
    public function handle(Logout $event): void
    {
        if ($event->user instanceof User) {
            AuditLog::create([
                'user_id' => $event->user->id,
                'action' => 'logout',
                'auditable_type' => User::class,
                'auditable_id' => $event->user->id,
                'old_values' => null,
                'new_values' => [
                    'email' => $event->user->email,
                    'role' => $event->user->role,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }
}
