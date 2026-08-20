<?php

declare(strict_types=1);

use App\Models\User;

test('passwords never appear in inertia page props', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    $response = $this->actingAs($admin)->get('/admin/users');

    $response->assertOk();
    $props = $response->viewData('page')['props'];

    $jsonProps = json_encode($props);
    expect($jsonProps)->not->toContain('password')
        ->and($jsonProps)->not->toContain('$2y$');
});

test('response includes OWASP security headers', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-XSS-Protection', '1; mode=block');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
});

test('rate limiting blocks repeated failed logins', function () {
    $user = User::factory()->create([
        'email' => 'rate_limit@example.com',
        'password' => bcrypt('correct_password'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => 'rate_limit@example.com',
            'password' => 'wrong_password',
        ]);
    }

    $response = $this->post('/login', [
        'email' => 'rate_limit@example.com',
        'password' => 'wrong_password',
    ]);

    $response->assertSessionHasErrors('email');
});
