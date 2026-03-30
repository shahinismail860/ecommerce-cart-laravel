<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;

/**
 * Repository for Cart data access.
 *
 * Handles all cart-related database operations including
 * finding/creating carts, managing items, and applying coupons.
 */
class CartRepository
{
    /**
     * Find an existing cart or create a new one for the given user identifier.
     */
    public function findOrCreateByUser(string $userIdentifier): Cart
    {
        return Cart::firstOrCreate(
            ['user_identifier' => $userIdentifier]
        );
    }

    /**
     * Get a cart with all its items and related products eagerly loaded.
     */
    public function getCartWithItems(string $userIdentifier): Cart
    {
        $cart = $this->findOrCreateByUser($userIdentifier);
        $cart->load(['items.product', 'coupon']);

        return $cart;
    }

    /**
     * Add a product to the cart or update quantity if it already exists.
     * Returns the created/updated cart item.
     */
    public function addItem(Cart $cart, Product $product, int $quantity): CartItem
    {
        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            // If product already in cart, increase the quantity
            $existingItem->update([
                'quantity' => $existingItem->quantity + $quantity,
            ]);

            return $existingItem->fresh();
        }

        // Create new cart item with current product price
        return $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => $quantity,
            'unit_price' => $product->price,
        ]);
    }

    /**
     * Update the quantity of a specific cart item.
     */
    public function updateItemQuantity(CartItem $cartItem, int $quantity): CartItem
    {
        $cartItem->update(['quantity' => $quantity]);

        return $cartItem->fresh();
    }

    /**
     * Remove a cart item.
     */
    public function removeItem(CartItem $cartItem): bool
    {
        return $cartItem->delete();
    }

    /**
     * Apply a coupon to the cart.
     */
    public function applyCoupon(Cart $cart, Coupon $coupon): Cart
    {
        $cart->update(['coupon_id' => $coupon->id]);

        return $cart->fresh(['coupon']);
    }

    /**
     * Remove the applied coupon from the cart.
     */
    public function removeCoupon(Cart $cart): Cart
    {
        $cart->update(['coupon_id' => null]);

        return $cart->fresh();
    }

    /**
     * Find a cart item by ID within a specific cart.
     */
    public function findCartItem(Cart $cart, int $cartItemId): ?CartItem
    {
        return $cart->items()->where('id', $cartItemId)->first();
    }

    /**
     * Clear all items from a cart.
     */
    public function clearCart(Cart $cart): void
    {
        $cart->items()->delete();
        $cart->update(['coupon_id' => null]);
    }
}
