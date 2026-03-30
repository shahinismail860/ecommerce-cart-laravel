<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\ApplyCouponRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;

/**
 * API Controller for Cart operations.
 *
 * Manages the shopping cart: viewing, adding/updating/removing items,
 * and applying/removing coupons. Uses CartService for business logic.
 *
 * User identification is session-based for simplicity.
 */
class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Get the user identifier from the session.
     * This provides a simple way to identify carts without full authentication.
     */
    private function getUserIdentifier(): string
    {
        return session()->getId();
    }

    /**
     * View the current cart with all items and summary.
     *
     * GET /api/cart
     */
    public function show(): JsonResponse
    {
        $cart = $this->cartService->getCart($this->getUserIdentifier());

        return (new CartResource($cart))->response()->setStatusCode(200);
    }

    /**
     * Add a product to the cart.
     *
     * POST /api/cart/items
     * Body: { "product_id": 1, "quantity": 2 }
     */
    public function addItem(AddToCartRequest $request): JsonResponse
    {
        try {
            $cartItem = $this->cartService->addToCart(
                $this->getUserIdentifier(),
                $request->validated('product_id'),
                $request->validated('quantity')
            );

            // Return updated cart
            $cart = $this->cartService->getCart($this->getUserIdentifier());

            return response()->json([
                'message' => 'Product added to cart successfully.',
                'cart'    => new CartResource($cart),
            ], 201);
        } catch (InsufficientStockException $e) {
            return response()->json([
                'message'            => $e->getMessage(),
                'available_stock'    => $e->getAvailableStock(),
                'requested_quantity' => $e->getRequestedQuantity(),
            ], 422);
        }
    }

    /**
     * Update the quantity of a cart item.
     *
     * PUT /api/cart/items/{cartItemId}
     * Body: { "quantity": 3 }
     */
    public function updateItem(UpdateCartItemRequest $request, int $cartItemId): JsonResponse
    {
        try {
            $this->cartService->updateQuantity(
                $this->getUserIdentifier(),
                $cartItemId,
                $request->validated('quantity')
            );

            // Return updated cart
            $cart = $this->cartService->getCart($this->getUserIdentifier());

            return response()->json([
                'message' => 'Cart item updated successfully.',
                'cart'    => new CartResource($cart),
            ]);
        } catch (InsufficientStockException $e) {
            return response()->json([
                'message'            => $e->getMessage(),
                'available_stock'    => $e->getAvailableStock(),
                'requested_quantity' => $e->getRequestedQuantity(),
            ], 422);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Remove an item from the cart.
     *
     * DELETE /api/cart/items/{cartItemId}
     */
    public function removeItem(int $cartItemId): JsonResponse
    {
        try {
            $this->cartService->removeFromCart(
                $this->getUserIdentifier(),
                $cartItemId
            );

            // Return updated cart
            $cart = $this->cartService->getCart($this->getUserIdentifier());

            return response()->json([
                'message' => 'Item removed from cart.',
                'cart'    => new CartResource($cart),
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Apply a coupon code to the cart.
     *
     * POST /api/cart/coupon
     * Body: { "code": "FLAT50" }
     */
    public function applyCoupon(ApplyCouponRequest $request): JsonResponse
    {
        try {
            $this->cartService->applyCoupon(
                $this->getUserIdentifier(),
                $request->validated('code')
            );

            // Return updated cart
            $cart = $this->cartService->getCart($this->getUserIdentifier());

            return response()->json([
                'message' => 'Coupon applied successfully.',
                'cart'    => new CartResource($cart),
            ]);
        } catch (InvalidCouponException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove the applied coupon from the cart.
     *
     * DELETE /api/cart/coupon
     */
    public function removeCoupon(): JsonResponse
    {
        $this->cartService->removeCoupon($this->getUserIdentifier());

        // Return updated cart
        $cart = $this->cartService->getCart($this->getUserIdentifier());

        return response()->json([
            'message' => 'Coupon removed.',
            'cart'    => new CartResource($cart),
        ]);
    }
}
