<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\DynamicPricingService;


class ProductController extends Controller
{
  public function index(DynamicPricingService $pricingService)
{
    $products = Product::with('stock')->get();

    $data = $products->map(function ($product) use ($pricingService) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'base_price' => $product->base_price,
            'dynamic_price' => $pricingService->calculate($product),
        ];
    });

    return response()->json($data);
}
}
