<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('unauthenticated access to admin routes is redirected to login', function () {
    $response = $this->get('/admin/users');
    $response->assertRedirect('/login');

    $response = $this->get('/admin/audit-logs');
    $response->assertRedirect('/login');
});

test('unauthenticated access to trainer routes is redirected to login', function () {
    $response = $this->get('/trainer/clients');
    $response->assertRedirect('/login');
});

test('client cannot access admin routes (403)', function () {
    $client = User::factory()->client()->create();

    $response = $this->actingAs($client)->get('/admin/users');
    $response->assertForbidden();

    $response = $this->actingAs($client)->get('/admin/audit-logs');
    $response->assertForbidden();
});

test('client cannot access trainer routes (403)', function () {
    $client = User::factory()->client()->create();

    $response = $this->actingAs($client)->get('/trainer/clients');
    $response->assertForbidden();
});

test('trainer cannot access admin-only routes (403)', function () {
    $trainer = User::factory()->trainer()->create();

    $response = $this->actingAs($trainer)->get('/admin/users');
    $response->assertForbidden();

    $response = $this->actingAs($trainer)->get('/admin/audit-logs');
    $response->assertForbidden();
});

test('admin can access admin routes', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/users');
    $response->assertOk();

    $response = $this->actingAs($admin)->get('/admin/audit-logs');
    $response->assertOk();
});

test('trainer can access trainer routes', function () {
    $trainer = User::factory()->trainer()->create();

    $response = $this->actingAs($trainer)->get('/trainer/clients');
    $response->assertOk();
});

test('inactive or suspended users are forbidden from protected routes (403)', function () {
    $inactiveAdmin = User::factory()->admin()->create(['status' => 'inactive']);
    $response = $this->actingAs($inactiveAdmin)->get('/admin/users');
    $response->assertForbidden();

    $suspendedTrainer = User::factory()->trainer()->create(['status' => 'suspended']);
    $response = $this->actingAs($suspendedTrainer)->get('/trainer/clients');
    $response->assertForbidden();
});

test('soft-deleted users cannot authenticate', function () {
    $user = User::factory()->create([
        'email' => 'deleted@example.com',
        'password' => bcrypt('secret123'),
    ]);

    $user->delete();

    $response = $this->post('/login', [
        'email' => 'deleted@example.com',
        'password' => 'secret123',
    ]);

    $this->assertGuest();
});

test('trainer B cannot view or modify trainer A assigned clients (403)', function () {
    $trainerA = User::factory()->trainer()->create();
    $trainerB = User::factory()->trainer()->create();

    $clientA = User::factory()->client()->create([
        'assigned_trainer_id' => $trainerA->id,
    ]);

    // Trainer B tries to view Client A
    $response = $this->actingAs($trainerB)->get("/trainer/clients/{$clientA->id}");
    $response->assertForbidden();

    // Trainer B tries to update notes on Client A
    $response = $this->actingAs($trainerB)->patch("/trainer/clients/{$clientA->id}/notes", [
        'notes' => 'Unauthorized note attempt',
    ]);
    $response->assertForbidden();
});

test('trainer B cannot modify trainer A profile (403)', function () {
    $trainerA = User::factory()->trainer()->create();
    $trainerB = User::factory()->trainer()->create();

    expect(Gate::forUser($trainerB)->allows('update', $trainerA))->toBeFalse();
    expect(Gate::forUser($trainerB)->allows('delete', $trainerA))->toBeFalse();
});
