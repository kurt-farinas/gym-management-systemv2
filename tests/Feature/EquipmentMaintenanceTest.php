<?php

declare(strict_types=1);

use App\Models\Equipment;
use App\Models\EquipmentMaintenanceLog;
use App\Models\User;

test('admin can create, update and delete equipment', function () {
    $admin = User::factory()->admin()->create();

    // Create equipment
    $response = $this->actingAs($admin)->postJson('/api/equipment', [
        'name' => 'Treadmill Commercial Pro',
        'category' => 'Cardio',
        'serial_number' => 'TRD-99881',
        'status' => 'operational',
        'purchase_date' => '2025-01-10',
        'purchase_cost' => 3500.00,
        'warranty_expires_at' => '2027-01-10',
    ]);

    $response->assertCreated();
    expect(Equipment::where('serial_number', 'TRD-99881')->exists())->toBeTrue();
    $equipment = Equipment::where('serial_number', 'TRD-99881')->first();

    // Update equipment
    $updateResponse = $this->actingAs($admin)->putJson("/api/equipment/{$equipment->id}", [
        'name' => 'Treadmill Commercial Pro X',
        'category' => 'Cardio',
        'status' => 'under_maintenance',
    ]);
    $updateResponse->assertOk();
    $equipment->refresh();
    expect($equipment->name)->toBe('Treadmill Commercial Pro X')
        ->and($equipment->status)->toBe('under_maintenance');

    // Delete equipment
    $deleteResponse = $this->actingAs($admin)->deleteJson("/api/equipment/{$equipment->id}");
    $deleteResponse->assertOk();
    $this->assertSoftDeleted('equipment', ['id' => $equipment->id]);
});

test('non-admin cannot manage equipment (403)', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create();
    $equipment = Equipment::factory()->create();

    $this->actingAs($trainer)->postJson('/api/equipment', ['name' => 'Barbell'])->assertForbidden();
    $this->actingAs($client)->deleteJson("/api/equipment/{$equipment->id}")->assertForbidden();
});

test('creating a maintenance log updates equipment status and tracks costs', function () {
    $admin = User::factory()->admin()->create();
    $equipment = Equipment::factory()->create(['status' => 'operational']);

    $response = $this->actingAs($admin)->postJson("/api/equipment/{$equipment->id}/maintenance", [
        'maintenance_type' => 'repair',
        'description' => 'Replaced worn motor belt',
        'cost' => 175.50,
        'performed_by_user_id' => $admin->id,
        'performed_at' => '2026-08-20',
        'equipment_status' => 'operational',
    ]);

    $response->assertCreated();

    $equipment->refresh();
    expect($equipment->status)->toBe('operational');

    expect(EquipmentMaintenanceLog::where('equipment_id', $equipment->id)->count())->toBe(1);
    $log = EquipmentMaintenanceLog::where('equipment_id', $equipment->id)->first();
    expect((float) $log->cost)->toBe(175.50)
        ->and($log->performed_by_user_id)->toBe($admin->id);
});
