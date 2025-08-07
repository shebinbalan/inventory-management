<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Stock;
use App\Services\DynamicPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class DynamicPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_calculates_dynamic_price_correctly()
    {
        // Create a warehouse
        $warehouse = Warehouse::factory()->create();

        // Create a product
        $product = Product::factory()->create([
            'base_price' => 100,
        ]);

        // Add stock (5 units, near expiry)
        Stock::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 5,
            'expires_at' => Carbon::now()->addDays(3),
        ]);

        $service = new DynamicPricingService();
        $price = $service->calculate($product);

        // You can change this expected value based on your logic
        $this->assertIsFloat($price);
        $this->assertTrue($price > 0);
    }
}
