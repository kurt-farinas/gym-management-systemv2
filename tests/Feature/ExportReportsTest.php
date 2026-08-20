<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\MembershipPayment;
use App\Models\Sale;
use App\Models\User;

test('admin can export sales log to csv', function () {
    $admin = User::factory()->admin()->create();
    $cashier = User::factory()->admin()->create(['name' => 'Cashier Bob']);
    $customer = User::factory()->client()->create(['name' => 'John Doe']);

    Sale::create([
        'invoice_number' => 'INV-2026-9999',
        'cashier_user_id' => $cashier->id,
        'customer_user_id' => $customer->id,
        'subtotal' => 125.50,
        'total_amount' => 125.50,
        'payment_method' => 'cash',
        'status' => 'completed',
    ]);

    $response = $this->actingAs($admin)->get('/admin/pos/export-csv');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    // Streamed content check
    ob_start();
    $response->sendContent();
    $content = ob_get_clean();

    expect($content)->toContain('Invoice Number')
        ->and($content)->toContain('INV-2026-9999')
        ->and($content)->toContain('125.50')
        ->and($content)->toContain('CASH');
});

test('admin can export attendance log to csv', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create([
        'name' => 'Alice Member',
        'email' => 'alice.member@gym.com',
    ]);

    Attendance::create([
        'user_id' => $client->id,
        'checked_in_at' => now()->subHours(2),
        'checked_out_at' => now()->subHour(),
        'duration_minutes' => 60,
        'check_in_method' => 'qr',
    ]);

    $response = $this->actingAs($admin)->get('/admin/attendance/export-csv');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    ob_start();
    $response->sendContent();
    $content = ob_get_clean();

    expect($content)->toContain('Member Name')
        ->and($content)->toContain('Alice Member')
        ->and($content)->toContain('alice.member@gym.com')
        ->and($content)->toContain('QR');
});

test('admin can export revenue analytics to csv', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    Sale::create([
        'invoice_number' => 'INV-REV-001',
        'cashier_user_id' => $admin->id,
        'customer_user_id' => $client->id,
        'subtotal' => 50.00,
        'total_amount' => 50.00,
        'payment_method' => 'cash',
        'status' => 'completed',
    ]);

    MembershipPayment::create([
        'user_id' => $client->id,
        'amount' => 200.00,
        'payment_method' => 'cash',
        'plan_type' => 'monthly',
        'start_date' => now()->toDateString(),
        'end_date' => now()->addMonth()->toDateString(),
        'invoice_number' => 'INV-MEM-REV01',
        'received_by_user_id' => $admin->id,
    ]);

    $response = $this->actingAs($admin)->get('/admin/analytics/export-csv');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    ob_start();
    $response->sendContent();
    $content = ob_get_clean();

    expect($content)->toContain('POS Retail Sales ($)')
        ->and($content)->toContain('Membership Dues ($)')
        ->and($content)->toContain('Total Gross Revenue ($)')
        ->and($content)->toContain('250.00');
});

test('non-admin users cannot export reports', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();

    // Trainer blocked
    $this->actingAs($trainer)->get('/admin/pos/export-csv')->assertForbidden();
    $this->actingAs($trainer)->get('/admin/attendance/export-csv')->assertForbidden();
    $this->actingAs($trainer)->get('/admin/analytics/export-csv')->assertForbidden();

    // Client blocked
    $this->actingAs($client)->get('/admin/pos/export-csv')->assertForbidden();
    $this->actingAs($client)->get('/admin/attendance/export-csv')->assertForbidden();
    $this->actingAs($client)->get('/admin/analytics/export-csv')->assertForbidden();

    // Guest redirected
    $this->post('/logout');
    $this->get('/admin/pos/export-csv')->assertRedirect('/login');
});
