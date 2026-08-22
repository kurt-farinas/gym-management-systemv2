<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    public function index(Request $request): Response
    {
        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'category', 'sku', 'selling_price', 'stock_quantity', 'low_stock_threshold', 'image_path']);

        $recentSales = Sale::query()
            ->with(['items.product', 'cashier:id,name', 'customer:id,name'])
            ->latest('id')
            ->take(15)
            ->get();

        return Inertia::render('Admin/POS/Index', [
            'products' => $products,
            'recentSales' => $recentSales,
        ]);
    }
}
