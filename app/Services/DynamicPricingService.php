<?php

namespace App\Services;

use App\Models\Product;
use Carbon\Carbon;

class DynamicPricingService
{
    public function calculate(Product $product): float
    {
        $basePrice = $product->base_price;
        $stocks = $product->stock; 

        $totalQty = $stocks->sum('quantity');
        $nearExpiryQty = $stocks->where('expires_at', '<=', Carbon::now()->addDays(7))->sum('quantity');

        
        $adjustedPrice = $basePrice;

        if ($totalQty < 10) {
            $adjustedPrice *= 1.30; 
        } elseif ($totalQty >= 10 && $totalQty <= 50) {
            $adjustedPrice *= 1.10; 
        } elseif ($totalQty > 100) {
            $adjustedPrice *= 0.80; 
        }

        
        if ($nearExpiryQty > 0 && $totalQty > 0) {
            $nearExpiryRatio = $nearExpiryQty / $totalQty;
            $adjustedPrice *= (1 - 0.25 * $nearExpiryRatio); 
        }

        return round($adjustedPrice, 2);
    }
}
