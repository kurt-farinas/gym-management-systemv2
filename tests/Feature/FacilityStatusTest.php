<?php

declare(strict_types=1);

use App\Models\Facility;
use App\Models\User;

test('admin can manage facilities as simple status tracking', function () {
    $admin = User::factory()->admin()->create();

    // Create facility
    $response = $this->actingAs($admin)->postJson('/api/facilities', [
        'name' => 'Main Aerobics Studio',
        'description' => 'Building A, 2nd Floor. Equipped with sound system.',
        'capacity' => 30,
        'status' => 'open',
    ]);

    $response->assertCreated();
    expect(Facility::where('name', 'Main Aerobics Studio')->exists())->toBeTrue();
    $facility = Facility::where('name', 'Main Aerobics Studio')->first();

    // Update facility status/condition
    $updateResponse = $this->actingAs($admin)->putJson("/api/facilities/{$facility->id}", [
        'name' => 'Main Aerobics Studio',
        'description' => 'Mirror panel cracked, awaiting replacement.',
        'capacity' => 30,
        'status' => 'maintenance',
    ]);
    $updateResponse->assertOk();
    $facility->refresh();
    expect($facility->status)->toBe('maintenance');

    // Delete facility
    $deleteResponse = $this->actingAs($admin)->deleteJson("/api/facilities/{$facility->id}");
    $deleteResponse->assertOk();
    $this->assertSoftDeleted('facilities', ['id' => $facility->id]);
});

test('non-admin cannot manage facilities (403)', function () {
    $client = User::factory()->client()->create();
    $facility = Facility::factory()->create();

    $this->actingAs($client)->postJson('/api/facilities', ['name' => 'Sauna'])->assertForbidden();
    $this->actingAs($client)->deleteJson("/api/facilities/{$facility->id}")->assertForbidden();
});
