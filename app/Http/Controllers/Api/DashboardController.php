<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Stock;
use App\Models\Warehouse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function report()
{
    $now = Carbon::now();
    $nearExpiry = $now->copy()->addDays(7);

    $allStock = Stock::with('warehouse')->get();

    $totalProducts = Product::count();
    $totalStockUnits = $allStock->sum('quantity');
    $nearExpiryUnits = $allStock->where('expires_at', '<=', $nearExpiry)->sum('quantity');

    $lowStockProducts = Product::with('stock')->get()->filter(function ($product) {
        return $product->stock->sum('quantity') < 10;
    })->count();

    $warehouses = Warehouse::with('stock')->get();

    $warehouseSummary = $warehouses->map(function ($warehouse) use ($nearExpiry) {
        $stock = $warehouse->stock;
        return [
            'warehouse_id' => $warehouse->id,
            'name' => $warehouse->name,
            'total_products' => $stock->unique('product_id')->count(),
            'total_quantity' => $stock->sum('quantity'),
            'near_expiry' => $stock->where('expires_at', '<=', $nearExpiry)->sum('quantity'),
        ];
    });

    $mostStock = $warehouseSummary->sortByDesc('total_quantity')->first();
    $mostExpiring = $warehouseSummary->sortByDesc('near_expiry')->first();

    return response()->json([
        'stock_overview' => [
            'total_products' => $totalProducts,
            'total_stock_units' => $totalStockUnits,
            'near_expiry_units' => $nearExpiryUnits,
            'low_stock_products' => $lowStockProducts,
        ],
        'warehouse_efficiency' => [
            'total_warehouses' => $warehouses->count(),
            'warehouse_summary' => $warehouseSummary,
            'most_stock' => [
                'warehouse_id' => $mostStock['warehouse_id'],
                'quantity' => $mostStock['total_quantity'],
            ],
            'most_expiring' => [
                'warehouse_id' => $mostExpiring['warehouse_id'],
                'expiring_units' => $mostExpiring['near_expiry'],
            ],
        ]
    ]);
}
}
