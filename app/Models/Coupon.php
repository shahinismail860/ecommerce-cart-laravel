<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Coupon Model
 *
 * Represents a discount coupon that can be applied to a cart.
 * Supports two discount types:
 *   - 'flat'       : A fixed amount discount (e.g., ₹50 off)
 *   - 'percentage'  : A percentage-based discount (e.g., 10% off)
 *
 * @property int $id
 * @property string $code
 * @property string $type
 * @property float $value
 * @property float|null $min_cart_total
 * @property float|null $max_discount
 * @property bool $is_active
 * @property \Carbon\Carbon|null $expires_at
 */
class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_cart_total',
        'max_discount',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'value'          => 'decimal:2',
        'min_cart_total'  => 'decimal:2',
        'max_discount'    => 'decimal:2',
        'is_active'      => 'boolean',
        'expires_at'     => 'datetime',
    ];

    /**
     * Scope to filter only active coupons.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter only valid (active and not expired) coupons.
     */
    public function scopeValid($query)
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Calculate the discount amount for a given subtotal.
     *
     * For flat coupons: returns the flat value (capped at subtotal).
     * For percentage coupons: calculates percentage, applies max_discount cap if set.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'flat') {
            // Flat discount cannot exceed the subtotal
            return min((float) $this->value, $subtotal);
        }

        // Percentage discount calculation
        $discount = ($subtotal * (float) $this->value) / 100;

        // Apply maximum discount cap if set
        if ($this->max_discount !== null) {
            $discount = min($discount, (float) $this->max_discount);
        }

        // Discount cannot exceed subtotal
        return min($discount, $subtotal);
    }

    /**
     * Check if the coupon is valid for use.
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Check if the coupon meets the minimum cart total requirement.
     */
    public function meetsMinimumTotal(float $subtotal): bool
    {
        if ($this->min_cart_total === null) {
            return true;
        }

        return $subtotal >= (float) $this->min_cart_total;
    }
}
