<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warehouse;
use Carbon\Carbon;

class WarehouseController extends Controller
{
   public function report($id)
{
    $warehouse = Warehouse::findOrFail($id);

    $now = Carbon::now();
    $nearExpiryDate = $now->copy()->addDays(7);

    $stock = $warehouse->stock()
        ->with('product')
        ->get();

    $report = [];

    foreach ($stock->groupBy('product_id') as $product_id => $entries) {
        $totalQuantity = $entries->sum('quantity');

        $hasNearExpiry = $entries->contains(function ($entry) use ($nearExpiryDate) {
            return $entry->expires_at <= $nearExpiryDate;
        });

        $report[] = [
            'product_id' => $product_id,
            'name' => $entries->first()->product->name,
            'total_quantity' => $totalQuantity,
            'near_expiry' => $hasNearExpiry,
        ];
    }

    return response()->json([
        'warehouse_id' => $warehouse->id,
        'products' => $report,
    ]);
}
}
