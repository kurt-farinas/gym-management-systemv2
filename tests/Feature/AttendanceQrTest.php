<?php

declare(strict_types=1);

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

test('qr scan creates check-in record for valid token', function () {
    $client = User::factory()->client()->create([
        'qr_code_token' => str_repeat('a', 64),
    ]);

    $response = $this->postJson('/api/attendance/scan', [
        'qr_code_token' => str_repeat('a', 64),
    ]);

    $response->assertOk()
        ->assertJson([
            'status' => 'checked_in',
            'user_id' => $client->id,
        ]);

    expect(Attendance::where('user_id', $client->id)->count())->toBe(1);
    $attendance = Attendance::where('user_id', $client->id)->first();
    expect($attendance->checked_out_at)->toBeNull()
        ->and($attendance->duration_minutes)->toBeNull();
});

test('qr scan within 5 minute cooldown returns already_checked_in and does not checkout', function () {
    $client = User::factory()->client()->create([
        'qr_code_token' => str_repeat('b', 64),
    ]);

    // First scan: check in
    Carbon::setTestNow('2026-08-21 10:00:00');
    $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('b', 64)]);

    // Second scan 3 minutes later (within 5-min cooldown)
    Carbon::setTestNow('2026-08-21 10:03:00');
    $response = $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('b', 64)]);

    $response->assertOk()
        ->assertJson([
            'status' => 'already_checked_in',
            'message' => 'Already checked in. Please wait before scanning again.',
        ]);

    $attendance = Attendance::where('user_id', $client->id)->first();
    expect($attendance->checked_out_at)->toBeNull()
        ->and($attendance->duration_minutes)->toBeNull();
});

test('qr scan after 5 minutes checks out client and calculates duration_minutes', function () {
    $client = User::factory()->client()->create([
        'qr_code_token' => str_repeat('c', 64),
    ]);

    // Check in at 10:00
    Carbon::setTestNow('2026-08-21 10:00:00');
    $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('c', 64)]);

    // Scan at 11:15 (75 minutes later)
    Carbon::setTestNow('2026-08-21 11:15:00');
    $response = $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('c', 64)]);

    $response->assertOk()
        ->assertJson([
            'status' => 'checked_out',
            'duration_minutes' => 75,
        ]);

    $attendance = Attendance::where('user_id', $client->id)->first();
    expect($attendance->checked_out_at)->not->toBeNull()
        ->and($attendance->duration_minutes)->toBe(75);
});

test('subsequent scan after checkout creates a brand new check-in record', function () {
    $client = User::factory()->client()->create([
        'qr_code_token' => str_repeat('d', 64),
    ]);

    // Check in at 09:00
    Carbon::setTestNow('2026-08-21 09:00:00');
    $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('d', 64)]);

    // Check out at 10:00
    Carbon::setTestNow('2026-08-21 10:00:00');
    $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('d', 64)]);

    // New check-in at 17:00
    Carbon::setTestNow('2026-08-21 17:00:00');
    $response = $this->postJson('/api/attendance/scan', ['qr_code_token' => str_repeat('d', 64)]);

    $response->assertOk()
        ->assertJson(['status' => 'checked_in']);

    expect(Attendance::where('user_id', $client->id)->count())->toBe(2);
});

test('scheduled auto-close command closes all stale open attendance records', function () {
    Carbon::setTestNow('2026-08-21 08:00:00');
    $openAttendance = Attendance::factory()->create([
        'checked_in_at' => '2026-08-21 08:00:00',
        'checked_out_at' => null,
        'duration_minutes' => null,
    ]);

    // Fast-forward to end of day 23:59:59
    Carbon::setTestNow('2026-08-21 23:59:59');

    Artisan::call('attendances:auto-close');

    $openAttendance->refresh();
    expect($openAttendance->checked_out_at)->not->toBeNull()
        ->and($openAttendance->duration_minutes)->toBeGreaterThan(0);
});

test('qr scan with non-existent token returns 404', function () {
    $response = $this->postJson('/api/attendance/scan', [
        'qr_code_token' => str_repeat('z', 64),
    ]);

    $response->assertNotFound();
});

test('qr scan for a client with expired or inactive membership is rejected', function () {
    $client = User::factory()->client()->create([
        'qr_code_token' => str_repeat('e', 64),
        'membership_status' => 'expired',
        'membership_expires_at' => now()->subDay(),
    ]);

    $response = $this->postJson('/api/attendance/scan', [
        'qr_code_token' => str_repeat('e', 64),
    ]);

    $response->assertStatus(422)
        ->assertJson([
            'message' => 'Membership is expired or inactive.',
        ]);

    expect(Attendance::where('user_id', $client->id)->count())->toBe(0);
});
