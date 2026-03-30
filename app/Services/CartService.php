<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;

/**
 * Service class for cart-related business logic.
 *
 * This is the core service layer that orchestrates cart operations.
 * It enforces business rules such as stock validation, coupon application,
 * and total calculation. Controllers delegate to this service
 * rather than interacting with repositories directly.
 */
class CartService
{
    public function __construct(
        protected CartRepository $cartRepository,
        protected ProductRepository $productRepository,
        protected CouponService $couponService
    ) {}

    /**
     * Get the current cart with items loaded.
     */
    public function getCart(string $userIdentifier): Cart
    {
        return $this->cartRepository->getCartWithItems($userIdentifier);
    }

    /**
     * Add a product to the cart.
     *
     * Validates that sufficient stock is available before adding.
     * If the product already exists in the cart, the quantity is incremented.
     *
     * @throws InsufficientStockException
     */
    public function addToCart(string $userIdentifier, int $productId, int $quantity): CartItem
    {
        $product = $this->productRepository->findOrFail($productId);
        $cart = $this->cartRepository->findOrCreateByUser($userIdentifier);

        // Check if product already exists in cart and calculate total needed quantity
        $existingItem = $cart->items()->where('product_id', $productId)->first();
        $totalQuantity = $existingItem ? $existingItem->quantity + $quantity : $quantity;

        // Validate stock availability
        if (!$product->hasStock($totalQuantity)) {
            throw new InsufficientStockException(
                $totalQuantity,
                $product->stock,
                $product->name
            );
        }

        return $this->cartRepository->addItem($cart, $product, $quantity);
    }

    /**
     * Update the quantity of an item in the cart.
     *
     * Validates that the new quantity does not exceed available stock.
     *
     * @throws InsufficientStockException
     */
    public function updateQuantity(string $userIdentifier, int $cartItemId, int $quantity): CartItem
    {
        $cart = $this->cartRepository->findOrCreateByUser($userIdentifier);
        $cartItem = $this->cartRepository->findCartItem($cart, $cartItemId);

        if (!$cartItem) {
            throw new \InvalidArgumentException('Cart item not found.');
        }

        // Load the associated product to check stock
        $product = $cartItem->product;

        // Validate stock for the new quantity
        if (!$product->hasStock($quantity)) {
            throw new InsufficientStockException(
                $quantity,
                $product->stock,
                $product->name
            );
        }

        return $this->cartRepository->updateItemQuantity($cartItem, $quantity);
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(string $userIdentifier, int $cartItemId): bool
    {
        $cart = $this->cartRepository->findOrCreateByUser($userIdentifier);
        $cartItem = $this->cartRepository->findCartItem($cart, $cartItemId);

        if (!$cartItem) {
            throw new \InvalidArgumentException('Cart item not found.');
        }

        return $this->cartRepository->removeItem($cartItem);
    }

    /**
     * Apply a coupon code to the cart.
     *
     * Validates the coupon and the minimum cart total before applying.
     *
     * @throws InvalidCouponException
     */
    public function applyCoupon(string $userIdentifier, string $couponCode): Cart
    {
        $cart = $this->getCart($userIdentifier);
        $coupon = $this->couponService->validateAndGet($couponCode);

        // Validate minimum cart total
        $subtotal = $cart->getSubtotal();
        if (!$coupon->meetsMinimumTotal($subtotal)) {
            throw new InvalidCouponException(
                "Minimum cart total of ₹{$coupon->min_cart_total} required to use this coupon."
            );
        }

        return $this->cartRepository->applyCoupon($cart, $coupon);
    }

    /**
     * Remove the applied coupon from the cart.
     */
    public function removeCoupon(string $userIdentifier): Cart
    {
        $cart = $this->cartRepository->findOrCreateByUser($userIdentifier);

        return $this->cartRepository->removeCoupon($cart);
    }

    /**
     * Get a summary of the cart including subtotal, discount, and total.
     */
    public function getCartSummary(string $userIdentifier): array
    {
        $cart = $this->getCart($userIdentifier);

        $subtotal = $cart->getSubtotal();
        $discount = $cart->getDiscount();
        $total = $cart->getTotal();

        return [
            'subtotal'     => round($subtotal, 2),
            'discount'     => round($discount, 2),
            'total'        => round($total, 2),
            'coupon_code'  => $cart->coupon?->code,
            'coupon_type'  => $cart->coupon?->type,
            'items_count'  => $cart->items->sum('quantity'),
        ];
    }
}
