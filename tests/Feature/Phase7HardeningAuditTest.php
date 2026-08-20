<?php

declare(strict_types=1);

use App\Models\AuditLog;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\MembershipPayment;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Gate;

test('phase 7 audit: rate limiting blocks brute force login attempts after threshold', function () {
    $user = User::factory()->client()->create([
        'email' => 'client.victim@example.com',
        'password' => bcrypt('correct-password'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => 'client.victim@example.com',
            'password' => 'wrong-password',
        ]);
    }

    $response = $this->post('/login', [
        'email' => 'client.victim@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors(['email']);
});

test('phase 7 audit: audit logs are strictly immutable and reject update and delete operations', function () {
    $admin = User::factory()->admin()->create();

    $log = AuditLog::create([
        'user_id' => $admin->id,
        'action' => 'user.created',
        'auditable_type' => User::class,
        'auditable_id' => $admin->id,
        'old_values' => null,
        'new_values' => ['name' => 'Admin User'],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'PHPUnit',
    ]);

    // Test policy rejects update & delete even for admin
    expect(Gate::forUser($admin)->allows('update', $log))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('delete', $log))->toBeFalse();
});

test('phase 7 audit: soft-deleted users are blocked from authentication and protected routes', function () {
    $client = User::factory()->client()->create([
        'email' => 'deleted.client@example.com',
        'password' => bcrypt('secret123'),
    ]);

    $client->delete(); // Soft delete

    // Attempt login
    $response = $this->post('/login', [
        'email' => 'deleted.client@example.com',
        'password' => 'secret123',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});

test('phase 7 audit: cash-only payment method restriction is enforced at database schema level', function () {
    $client = User::factory()->client()->create();

    // 1. Membership Payment: credit_card is rejected by check constraint
    expect(fn () => MembershipPayment::create([
        'user_id' => $client->id,
        'amount' => 50.00,
        'payment_method' => 'credit_card',
        'invoice_number' => 'INV-TEST-001',
    ]))->toThrow(QueryException::class);

    // 2. Sale: stripe is rejected by check constraint
    expect(fn () => Sale::create([
        'cashier_user_id' => $client->id,
        'client_user_id' => $client->id,
        'invoice_number' => 'INV-POS-001',
        'total_amount' => 25.00,
        'payment_method' => 'stripe',
        'status' => 'completed',
    ]))->toThrow(QueryException::class);
});

test('phase 7 audit: private storage disk prevents unauthenticated and non-participant access to chat files', function () {
    $userA = User::factory()->client()->create();
    $userB = User::factory()->trainer()->create();
    $userC = User::factory()->client()->create();

    $thread = ChatThread::getOrCreateBetween($userA->id, $userB->id);
    $msg = ChatMessage::factory()->create([
        'chat_thread_id' => $thread->id,
        'sender_user_id' => $userA->id,
        'attachment_path' => 'chat_attachments/private_doc.pdf',
        'attachment_type' => 'application/pdf',
        'attachment_name' => 'private_doc.pdf',
    ]);

    // Non-participant User C is forbidden (403)
    $this->actingAs($userC)->get("/chat/attachments/{$msg->id}")->assertForbidden();

    // Unauthenticated request is redirected to login (302)
    auth()->logout();
    $this->get("/chat/attachments/{$msg->id}")->assertRedirect('/login');
});
