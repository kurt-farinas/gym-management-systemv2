<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function storeSale(Request $request): JsonResponse
    {
        $request->validate([
            'customer_user_id' => ['nullable', 'exists:users,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $itemsData = $request->input('items');
        $cashier = $request->user();

        $sale = DB::transaction(function () use ($itemsData, $request, $cashier) {
            $productIds = collect($itemsData)->pluck('product_id')->all();

            // Lock products for update to ensure concurrency safety
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            // 1. Verify stock for all items BEFORE making any changes
            foreach ($itemsData as $item) {
                $product = $products->get($item['product_id']);
                if ($product->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for product '{$product->name}'. Available: {$product->stock_quantity}, requested: {$item['quantity']}."],
                    ]);
                }
            }

            // 2. Calculate totals and create sale
            $subtotal = 0.0;
            $saleItemsToInsert = [];
            $lowStockProducts = [];

            foreach ($itemsData as $item) {
                $product = $products->get($item['product_id']);
                $itemSubtotal = round($product->selling_price * $item['quantity'], 2);
                $subtotal += $itemSubtotal;

                $saleItemsToInsert[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'subtotal' => $itemSubtotal,
                ];

                // Atomic stock decrement
                $product->decrement('stock_quantity', $item['quantity']);
                $product->refresh();

                if ($product->isLowStock()) {
                    $lowStockProducts[] = $product;
                }
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-POS-'.Str::upper(Str::random(8)),
                'customer_user_id' => $request->input('customer_user_id'),
                'cashier_user_id' => $cashier->id,
                'subtotal' => $subtotal,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => $subtotal,
                'payment_method' => 'cash',
                'status' => 'completed',
            ]);

            foreach ($saleItemsToInsert as $saleItem) {
                $sale->items()->create($saleItem);
            }

            // Audit log entry for sale creation
            AuditLog::create([
                'user_id' => $cashier->id,
                'action' => 'sale.created',
                'auditable_type' => Sale::class,
                'auditable_id' => $sale->id,
                'new_values' => [
                    'invoice_number' => $sale->invoice_number,
                    'total_amount' => $sale->total_amount,
                    'item_count' => count($saleItemsToInsert),
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Dispatch low-stock notifications to admin users only
            if (! empty($lowStockProducts)) {
                $admins = User::where('role', 'admin')->where('status', 'active')->get();
                foreach ($lowStockProducts as $lowStockProduct) {
                    Notification::send($admins, new LowStockAlertNotification($lowStockProduct));
                }
            }

            return $sale;
        });

        return response()->json([
            'message' => 'Sale completed successfully.',
            'sale' => $sale->load('items.product'),
        ], 201);
    }

    public function voidSale(Request $request, Sale $sale): JsonResponse
    {
        Gate::authorize('void', $sale);

        $request->validate([
            'void_reason' => ['required', 'string', 'max:500'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($sale, $request, $user) {
            $sale->load('items.product');

            // Restore stock atomically in single transaction
            foreach ($sale->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            $sale->update([
                'status' => 'voided',
                'voided_at' => now(),
                'voided_by_user_id' => $user->id,
                'void_reason' => $request->input('void_reason'),
            ]);

            // Audit log entry for voided sale
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'sale.voided',
                'auditable_type' => Sale::class,
                'auditable_id' => $sale->id,
                'old_values' => ['status' => 'completed'],
                'new_values' => [
                    'status' => 'voided',
                    'void_reason' => $request->input('void_reason'),
                    'voided_by' => $user->name,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        return response()->json([
            'message' => 'Sale voided successfully and stock restored.',
            'sale' => $sale->fresh(),
        ]);
    }
}
