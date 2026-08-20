<?php

declare(strict_types=1);

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Support\Carbon;

test('membership renewal extends expiry from current expiry date if membership is active', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create([
        'membership_status' => 'active',
        'membership_expires_at' => Carbon::parse('2026-09-15'),
    ]);

    $response = $this->actingAs($admin)->postJson("/api/memberships/{$client->id}/renew", [
        'plan_type' => 'monthly',
        'amount' => 100.00,
        'months' => 1,
    ]);

    $response->assertOk();

    $client->refresh();
    expect($client->membership_status)->toBe('active')
        ->and($client->membership_expires_at->format('Y-m-d'))->toBe('2026-10-15');

    $payment = MembershipPayment::latest()->first();
    expect($payment->amount)->toBe('100.00')
        ->and($payment->payment_method)->toBe('cash')
        ->and($payment->start_date->format('Y-m-d'))->toBe('2026-09-15')
        ->and($payment->end_date->format('Y-m-d'))->toBe('2026-10-15');
});

test('membership renewal extends expiry from today if membership is expired or none', function () {
    Carbon::setTestNow('2026-08-21');

    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create([
        'membership_status' => 'expired',
        'membership_expires_at' => Carbon::parse('2026-07-01'),
    ]);

    $response = $this->actingAs($admin)->postJson("/api/memberships/{$client->id}/renew", [
        'plan_type' => 'monthly',
        'amount' => 100.00,
        'months' => 1,
    ]);

    $response->assertOk();

    $client->refresh();
    expect($client->membership_status)->toBe('active')
        ->and($client->membership_expires_at->format('Y-m-d'))->toBe('2026-09-21');

    $payment = MembershipPayment::latest()->first();
    expect($payment->start_date->format('Y-m-d'))->toBe('2026-08-21')
        ->and($payment->end_date->format('Y-m-d'))->toBe('2026-09-21');
});

test('membership renewal generates unique invoice numbers with INV-MEM prefix', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    $this->actingAs($admin)->postJson("/api/memberships/{$client->id}/renew", [
        'plan_type' => 'monthly',
        'amount' => 50.00,
        'months' => 1,
    ]);

    $this->actingAs($admin)->postJson("/api/memberships/{$client->id}/renew", [
        'plan_type' => 'monthly',
        'amount' => 50.00,
        'months' => 1,
    ]);

    $payments = MembershipPayment::where('user_id', $client->id)->get();
    expect($payments)->toHaveCount(2)
        ->and($payments[0]->invoice_number)->toStartWith('INV-MEM-')
        ->and($payments[1]->invoice_number)->toStartWith('INV-MEM-')
        ->and($payments[0]->invoice_number)->not->toBe($payments[1]->invoice_number);
});
