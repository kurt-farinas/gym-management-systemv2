<?php

declare(strict_types=1);

use App\Models\Attendance;
use App\Models\EquipmentMaintenanceLog;
use App\Models\MembershipPayment;
use App\Models\Sale;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Support\Carbon;

test('single source revenue calculates SUM(membership_payments) + SUM(completed sales) and excludes voided sales', function () {
    $admin = User::factory()->admin()->create();
    $client1 = User::factory()->client()->create();
    $client2 = User::factory()->client()->create();

    // Membership payments: $100 + $250 = $350
    MembershipPayment::factory()->create([
        'user_id' => $client1->id,
        'amount' => 100.00,
        'payment_method' => 'cash',
        'created_at' => Carbon::parse('2026-08-15 10:00:00'),
    ]);
    MembershipPayment::factory()->create([
        'user_id' => $client2->id,
        'amount' => 250.00,
        'payment_method' => 'cash',
        'created_at' => Carbon::parse('2026-08-18 14:00:00'),
    ]);

    // POS Completed sales: $45.00 + $80.00 = $125.00
    Sale::factory()->create([
        'total_amount' => 45.00,
        'status' => 'completed',
        'payment_method' => 'cash',
        'created_at' => Carbon::parse('2026-08-15 11:00:00'),
    ]);
    Sale::factory()->create([
        'total_amount' => 80.00,
        'status' => 'completed',
        'payment_method' => 'cash',
        'created_at' => Carbon::parse('2026-08-19 16:00:00'),
    ]);

    // Voided sale: $200.00 (MUST be excluded)
    Sale::factory()->create([
        'total_amount' => 200.00,
        'status' => 'voided',
        'payment_method' => 'cash',
        'created_at' => Carbon::parse('2026-08-17 12:00:00'),
    ]);

    $analyticsService = app(AnalyticsService::class);
    $financials = $analyticsService->getRevenueSummary('2026-08-01', '2026-08-31');

    expect($financials['membership_revenue'])->toBe(350.00)
        ->and($financials['pos_revenue'])->toBe(125.00)
        ->and($financials['total_revenue'])->toBe(475.00);

    // Verify analytics API endpoint
    $response = $this->actingAs($admin)->getJson('/api/analytics/revenue?start_date=2026-08-01&end_date=2026-08-31');
    $response->assertOk()
        ->assertJson([
            'membership_revenue' => 350.00,
            'pos_revenue' => 125.00,
            'total_revenue' => 475.00,
        ]);
});

test('analytics service computes attendance metrics and peak hours accurately', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    // 3 attendance sessions
    Attendance::factory()->create([
        'user_id' => $client->id,
        'checked_in_at' => '2026-08-20 07:15:00',
        'checked_out_at' => '2026-08-20 08:15:00',
        'duration_minutes' => 60,
    ]);
    Attendance::factory()->create([
        'user_id' => $client->id,
        'checked_in_at' => '2026-08-20 18:00:00',
        'checked_out_at' => '2026-08-20 19:30:00',
        'duration_minutes' => 90,
    ]);
    Attendance::factory()->create([
        'user_id' => $client->id,
        'checked_in_at' => '2026-08-21 18:15:00',
        'checked_out_at' => '2026-08-21 19:15:00',
        'duration_minutes' => 60,
    ]);

    $analyticsService = app(AnalyticsService::class);
    $attendanceMetrics = $analyticsService->getAttendanceMetrics('2026-08-01', '2026-08-31');

    expect($attendanceMetrics['total_visits'])->toBe(3)
        ->and($attendanceMetrics['average_duration_minutes'])->toBe(70)
        ->and($attendanceMetrics['peak_hour'])->toBe(18); // 6 PM had 2 visits

    $response = $this->actingAs($admin)->getJson('/api/analytics/attendance?start_date=2026-08-01&end_date=2026-08-31');
    $response->assertOk()
        ->assertJson([
            'total_visits' => 3,
            'average_duration_minutes' => 70,
            'peak_hour' => 18,
        ]);
});

test('analytics service computes equipment maintenance expenditure', function () {
    $admin = User::factory()->admin()->create();

    EquipmentMaintenanceLog::factory()->create(['cost' => 120.00, 'performed_at' => '2026-08-10']);
    EquipmentMaintenanceLog::factory()->create(['cost' => 350.50, 'performed_at' => '2026-08-15']);

    $analyticsService = app(AnalyticsService::class);
    $maintenanceExpenses = $analyticsService->getMaintenanceExpenses('2026-08-01', '2026-08-31');

    expect($maintenanceExpenses['total_cost'])->toBe(470.50)
        ->and($maintenanceExpenses['total_logs'])->toBe(2);
});
