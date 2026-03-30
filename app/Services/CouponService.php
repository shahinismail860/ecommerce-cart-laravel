<?php

namespace App\Services;

use App\Exceptions\InvalidCouponException;
use App\Models\Coupon;
use App\Repositories\CouponRepository;

/**
 * Service class for coupon-related business logic.
 *
 * Handles coupon validation and discount calculation,
 * keeping this logic separate from controllers and repositories.
 */
class CouponService
{
    public function __construct(
        protected CouponRepository $couponRepository
    ) {}

    /**
     * Validate a coupon code and return the coupon if valid.
     *
     * @throws InvalidCouponException
     */
    public function validateAndGet(string $code): Coupon
    {
        $coupon = $this->couponRepository->findValidByCode($code);

        if (!$coupon) {
            throw new InvalidCouponException('Coupon not found or has expired.');
        }

        if (!$coupon->isValid()) {
            throw new InvalidCouponException('This coupon is no longer valid.');
        }

        return $coupon;
    }

    /**
     * Calculate the discount amount for a given coupon and subtotal.
     * Also validates the minimum cart total requirement.
     *
     * @throws InvalidCouponException
     */
    public function calculateDiscount(Coupon $coupon, float $subtotal): float
    {
        if (!$coupon->meetsMinimumTotal($subtotal)) {
            throw new InvalidCouponException(
                "Minimum cart total of ₹{$coupon->min_cart_total} required to use this coupon."
            );
        }

        return $coupon->calculateDiscount($subtotal);
    }
}
