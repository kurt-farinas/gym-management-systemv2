<?php

declare(strict_types=1);

use App\Models\MembershipPayment;
use App\Models\Sale;

test('membership payment accepts cash payment method', function () {
    $payment = MembershipPayment::factory()->create([
        'payment_method' => 'cash',
    ]);

    expect($payment->payment_method)->toBe('cash');
});

test('sale accepts cash payment method', function () {
    $sale = Sale::factory()->create([
        'payment_method' => 'cash',
    ]);

    expect($sale->payment_method)->toBe('cash');
});
