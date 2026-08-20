<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Illuminate\Support\Facades\Notification;

test('sale creation decrements product stock atomically', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create([
        'stock_quantity' => 20,
        'selling_price' => 15.00,
    ]);

    $response = $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 5],
        ],
    ]);

    $response->assertCreated();

    $product->refresh();
    expect($product->stock_quantity)->toBe(15);

    $sale = Sale::latest()->first();
    expect((float) $sale->total_amount)->toBe(75.00)
        ->and($sale->status)->toBe('completed')
        ->and($sale->items()->count())->toBe(1);
});

test('sale creation fails atomically if any item has insufficient stock', function () {
    $admin = User::factory()->admin()->create();
    $product1 = Product::factory()->create(['stock_quantity' => 10]);
    $product2 = Product::factory()->create(['stock_quantity' => 2]);

    $response = $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [
            ['product_id' => $product1->id, 'quantity' => 5],
            ['product_id' => $product2->id, 'quantity' => 5], // Exceeds available stock (2)
        ],
    ]);

    $response->assertStatus(422);

    // Verify atomic rollback: product1 stock was NOT decremented
    $product1->refresh();
    $product2->refresh();
    expect($product1->stock_quantity)->toBe(10)
        ->and($product2->stock_quantity)->toBe(2);

    expect(Sale::count())->toBe(0);
});

test('admin can void a sale and stock is restored atomically', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    // Create a sale of 4 units (stock becomes 6)
    $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 4],
        ],
    ]);

    $product->refresh();
    expect($product->stock_quantity)->toBe(6);

    $sale = Sale::latest()->first();

    // Void the sale
    $response = $this->actingAs($admin)->postJson("/api/pos/sales/{$sale->id}/void", [
        'void_reason' => 'Customer changed mind',
    ]);

    $response->assertOk();

    // Verify stock restored
    $product->refresh();
    expect($product->stock_quantity)->toBe(10);

    $sale->refresh();
    expect($sale->status)->toBe('voided')
        ->and($sale->voided_at)->not->toBeNull()
        ->and($sale->voided_by_user_id)->toBe($admin->id);
});

test('non-admin cannot void a sale (403)', function () {
    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->trainer()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
    ]);

    $sale = Sale::latest()->first();

    $response = $this->actingAs($trainer)->postJson("/api/pos/sales/{$sale->id}/void", [
        'void_reason' => 'Unauthorized attempt',
    ]);

    $response->assertForbidden();
    $sale->refresh();
    expect($sale->status)->toBe('completed');
});

test('low stock notification is dispatched to admin users only', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->trainer()->create();
    $product = Product::factory()->create([
        'stock_quantity' => 6,
        'low_stock_threshold' => 5,
    ]);

    // Selling 2 units drops stock to 4 (<= 5)
    $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
    ]);

    Notification::assertSentTo($admin, LowStockAlertNotification::class);
    Notification::assertNotSentTo($trainer, LowStockAlertNotification::class);
});

test('voided sale total_amount is excluded from revenue sum queries', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['stock_quantity' => 20, 'selling_price' => 50.00]);

    // Create completed sale of 1 item ($50)
    $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
    ]);

    // Create completed sale of 2 items ($100) and void it
    $this->actingAs($admin)->postJson('/api/pos/sales', [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
    ]);
    $saleToVoid = Sale::latest()->first();
    $this->actingAs($admin)->postJson("/api/pos/sales/{$saleToVoid->id}/void", [
        'void_reason' => 'Test void',
    ]);

    // Revenue calculation: only completed sales
    $completedRevenue = (float) Sale::where('status', 'completed')->sum('total_amount');
    $allSalesSum = (float) Sale::sum('total_amount');

    expect($completedRevenue)->toBe(50.0)
        ->and($allSalesSum)->toBe(150.0);
});
