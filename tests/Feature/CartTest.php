<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_empty_cart()
    {
        $response = $this->getJson('/api/cart');

        $response->assertStatus(200)
            ->assertJsonPath('data.items', [])
            ->assertJsonPath('data.summary.total', 0);
    }

    public function test_can_add_item_to_cart()
    {
        $product = Product::factory()->create(['price' => 100, 'stock' => 10]);

        $response = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('cart.data.items.0.quantity', 2)
            ->assertJsonPath('cart.data.summary.subtotal', 200);
    }

    public function test_cannot_add_item_exceeding_stock()
    {
        $product = Product::factory()->create(['stock' => 5]);

        $response = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 10
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('available_stock', 5);
    }

    public function test_can_apply_flat_coupon()
    {
        $product = Product::factory()->create(['price' => 500, 'stock' => 10]);
        $coupon = Coupon::factory()->create(['type' => 'flat', 'value' => 100, 'min_cart_total' => 0]);

        // Add item
        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1
        ]);

        // Apply coupon
        $response = $this->postJson('/api/cart/coupon', [
            'code' => $coupon->code
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('cart.data.coupon.code', $coupon->code)
            ->assertJsonPath('cart.data.summary.discount', 100)
            ->assertJsonPath('cart.data.summary.total', 400); // 500 - 100
    }

    public function test_can_remove_cart_item()
    {
        $product = Product::factory()->create(['stock' => 10]);
        
        $addResponse = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1
        ]);
        
        $cartItemId = $addResponse->json('cart.data.items.0.id');

        $response = $this->deleteJson("/api/cart/items/{$cartItemId}");

        $response->assertStatus(200)
            ->assertJsonPath('cart.data.items', []);
    }
}
