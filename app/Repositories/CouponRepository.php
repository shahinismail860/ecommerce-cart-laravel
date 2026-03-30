<?php

namespace App\Repositories;

use App\Models\Coupon;

/**
 * Repository for Coupon data access.
 *
 * Handles coupon lookups with validation scopes.
 */
class CouponRepository
{
    /**
     * Find a valid coupon by its code.
     * Only returns active, non-expired coupons.
     */
    public function findValidByCode(string $code): ?Coupon
    {
        return Coupon::valid()
            ->where('code', strtoupper($code))
            ->first();
    }

    /**
     * Find a coupon by its code (regardless of validity).
     */
    public function findByCode(string $code): ?Coupon
    {
        return Coupon::where('code', strtoupper($code))->first();
    }
}
