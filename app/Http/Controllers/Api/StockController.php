<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Http\Requests\StoreStockRequest;

class StockController extends Controller
{
    public function store(StoreStockRequest $request)
{
    $data = $request->validated();

    $stock = Stock::updateOrCreate(
        [
            'product_id' => $data['product_id'],
            'warehouse_id' => $data['warehouse_id'],
            'expires_at' => $data['expires_at'],
        ],
        ['quantity' => $data['quantity']]
    );

    return response()->json([
        'message' => 'Stock updated successfully.',
        'stock' => $stock,
    ]);
}
}
