<?php

declare(strict_types=1);

use App\Models\ChatThread;
use App\Models\Equipment;
use App\Models\Meal;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Str;

test('end-to-end smoke: guest can view all public auth views', function () {
    $this->get('/')->assertOk();
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
    $this->get('/forgot-password')->assertOk();
});

test('end-to-end smoke: admin can access and render all 8 admin views and exports', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();

    // 1. Dashboard
    $this->actingAs($admin)->get('/dashboard')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Dashboard'));

    // 2. User Management (Index, Create, Edit)
    $this->actingAs($admin)->get('/admin/users')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Users/Index'));

    $this->actingAs($admin)->get('/admin/users/create')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Users/Create'));

    $this->actingAs($admin)->get("/admin/users/{$client->id}/edit")->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Users/Edit'));

    // 3. POS Register & Export
    $this->actingAs($admin)->get('/admin/pos')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/POS/Index'));
    $this->actingAs($admin)->get('/admin/pos/export-csv')->assertOk();

    // 4. Attendance Hub & Export
    $this->actingAs($admin)->get('/admin/attendance')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Attendance/Index'));
    $this->actingAs($admin)->get('/admin/attendance/export-csv')->assertOk();

    // 5. Revenue Analytics & Export
    $this->actingAs($admin)->get('/admin/analytics')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Analytics/Index'));
    $this->actingAs($admin)->get('/admin/analytics/export-csv')->assertOk();

    // 6. Equipment & Maintenance
    $this->actingAs($admin)->get('/admin/equipment')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Equipment/Index'));

    // 7. System Audit Logs
    $this->actingAs($admin)->get('/admin/audit-logs')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/AuditLogs/Index'));
});

test('end-to-end smoke: trainer can access and render all 5 trainer views', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create(['assigned_trainer_id' => $trainer->id]);

    // 1. Dashboard
    $this->actingAs($trainer)->get('/dashboard')->assertOk();

    // 2. Assigned Clients (Index & Show)
    $this->actingAs($trainer)->get('/trainer/clients')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Trainer/Clients/Index'));

    $this->actingAs($trainer)->get("/trainer/clients/{$client->id}")->assertOk()
        ->assertInertia(fn ($page) => $page->component('Trainer/Clients/Show'));

    // 3. Update Client Coaching Notes
    $this->actingAs($trainer)->patch("/trainer/clients/{$client->id}/notes", [
        'notes' => 'Updated coaching roadmap: Deload week starting Monday.',
    ])->assertRedirect();
    $this->assertDatabaseHas('users', ['id' => $client->id, 'notes' => 'Updated coaching roadmap: Deload week starting Monday.']);

    // 4. Workout Plan Builder
    $this->actingAs($trainer)->get('/trainer/workout-plans')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Trainer/WorkoutPlans/Index'));

    // 5. Meal Plan Builder
    $this->actingAs($trainer)->get('/trainer/meal-plans')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Trainer/MealPlans/Index'));

    // 6. Coaching Bookings Schedule
    $this->actingAs($trainer)->get('/trainer/bookings')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Trainer/Bookings/Index'));
});

test('end-to-end smoke: client can access all 5 client member views', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create([
        'assigned_trainer_id' => $trainer->id,
        'membership_status' => 'active',
    ]);

    // 1. Dashboard
    $this->actingAs($client)->get('/dashboard')->assertOk();

    // 2. Digital QR Turnstile Pass
    $this->actingAs($client)->get('/client/qr-pass')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Client/QrCode'));

    // 3. Member Workouts
    $this->actingAs($client)->get('/client/workouts')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Client/Workouts'));

    // 4. Progress Tracking Logs
    $this->actingAs($client)->get('/client/progress')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Client/Progress'));

    // 5. Coaching Self-Booking Portal
    $this->actingAs($client)->get('/client/bookings')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Client/Bookings'));
});

test('end-to-end smoke: complete profile settings and password update cycle', function () {
    $user = User::factory()->client()->create(['password' => bcrypt('old-password')]);

    // 1. Profile Edit Page
    $this->actingAs($user)->get('/profile')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Profile/Edit'));

    // 2. Update Profile Information
    $this->actingAs($user)->patch('/profile', [
        'name' => 'Updated User Name',
        'email' => 'updated.user@gym.com',
    ])->assertSessionHasNoErrors()->assertRedirect('/profile');

    $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated User Name', 'email' => 'updated.user@gym.com']);

    // 3. Update Password
    $this->actingAs($user)->put('/password', [
        'current_password' => 'old-password',
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])->assertSessionHasNoErrors()->assertRedirect();
});

test('end-to-end smoke: complete chat workflow between member and trainer', function () {
    $trainer = User::factory()->trainer()->create();
    $client = User::factory()->client()->create(['assigned_trainer_id' => $trainer->id]);

    // 1. Client loads chat view
    $this->actingAs($client)->get('/chat')->assertOk()
        ->assertInertia(fn ($page) => $page->component('Chat/Index'));

    // 2. Client sends message to trainer
    $msgResponse = $this->actingAs($client)->postJson('/api/chat/messages', [
        'recipient_id' => $trainer->id,
        'message' => 'Hey Coach, what time is our session?',
    ]);
    $msgResponse->assertCreated();

    $thread = ChatThread::getOrCreateBetween($client->id, $trainer->id);

    // 3. Trainer checks thread messages
    $messages = $this->actingAs($trainer)->getJson("/api/chat/threads/{$thread->id}/messages");
    $messages->assertOk();
    $messages->assertJsonFragment(['message' => 'Hey Coach, what time is our session?']);

    // 4. Trainer marks thread as read
    $this->actingAs($trainer)->postJson("/api/chat/threads/{$thread->id}/read")->assertOk();
});

test('end-to-end smoke: complete POS checkout and restoral workflow', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->client()->create();
    $product = Product::factory()->create([
        'selling_price' => 50.00,
        'stock_quantity' => 10,
        'low_stock_threshold' => 3,
    ]);

    // 1. Perform sale
    $response = $this->actingAs($admin)->postJson('/api/pos/sales', [
        'customer_user_id' => $client->id,
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);
    $response->assertCreated();
    expect($product->fresh()->stock_quantity)->toBe(8);

    $saleId = $response->json('sale.id');
    $sale = Sale::findOrFail($saleId);

    // 2. Void sale & restore stock
    $voidResponse = $this->actingAs($admin)->postJson("/api/pos/sales/{$sale->id}/void", [
        'void_reason' => 'Customer changed mind before leaving counter',
    ]);
    $voidResponse->assertOk();
    expect($product->fresh()->stock_quantity)->toBe(10);
    expect($sale->fresh()->status)->toBe('voided');
});

test('end-to-end smoke: complete turnstile contactless QR workflow', function () {
    $token = Str::random(64);
    $client = User::factory()->client()->create([
        'membership_status' => 'active',
        'membership_expires_at' => now()->addMonth(),
        'qr_code_token' => $token,
    ]);

    // 1. First Scan (Check-in)
    $inResponse = $this->postJson('/api/attendance/scan', ['qr_code_token' => $token]);
    $inResponse->assertOk();
    $inResponse->assertJson(['status' => 'checked_in']);

    // 2. Anti-cooldown protection (within 5 mins returns already_checked_in without double check-in)
    $rapidScan = $this->postJson('/api/attendance/scan', ['qr_code_token' => $token]);
    $rapidScan->assertOk();
    $rapidScan->assertJson(['status' => 'already_checked_in']);
});
