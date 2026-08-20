<?php

declare(strict_types=1);

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('audit log entry is created on successful user login', function () {
    $user = User::factory()->create([
        'email' => 'login_test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $this->post('/login', [
        'email' => 'login_test@example.com',
        'password' => 'password123',
    ]);

    expect(AuditLog::where('action', 'login')->where('user_id', $user->id)->exists())->toBeTrue();
});

test('audit log entry is created on user logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/logout');

    expect(AuditLog::where('action', 'logout')->where('user_id', $user->id)->exists())->toBeTrue();
});

test('audit log entry is created on user creation', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post('/admin/users', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
        'role' => 'client',
        'status' => 'active',
    ]);

    $createdUser = User::where('email', 'john@example.com')->first();
    expect($createdUser)->not->toBeNull();

    expect(AuditLog::where('action', 'user.created')->where('auditable_id', $createdUser->id)->exists())->toBeTrue();
});

test('audit log entry is created on user deletion', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    $this->actingAs($admin)->delete("/admin/users/{$client->id}");

    expect(AuditLog::where('action', 'user.deleted')->where('auditable_id', $client->id)->exists())->toBeTrue();
});

test('audit log entry is created on role change', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create(['role' => 'client']);

    $this->actingAs($admin)->put("/admin/users/{$client->id}", [
        'name' => $client->name,
        'email' => $client->email,
        'role' => 'trainer',
        'status' => 'active',
    ]);

    $client->refresh();
    expect($client->role)->toBe('trainer');

    expect(AuditLog::where('action', 'role.changed')->where('auditable_id', $client->id)->exists())->toBeTrue();
});

test('audit log cannot be created or modified via policy', function () {
    $admin = User::factory()->admin()->create();
    $log = AuditLog::factory()->create();

    expect(Gate::forUser($admin)->allows('create', AuditLog::class))->toBeFalse();
    expect(Gate::forUser($admin)->allows('update', $log))->toBeFalse();
    expect(Gate::forUser($admin)->allows('delete', $log))->toBeFalse();
});
