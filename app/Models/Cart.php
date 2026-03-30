<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cart Model
 *
 * Represents a shopping cart identified by a session-based user identifier.
 * Each cart can contain multiple items and have one coupon applied.
 *
 * @property int $id
 * @property string $user_identifier
 * @property int|null $coupon_id
 */
class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_identifier',
        'coupon_id',
    ];

    /**
     * Get all items in this cart.
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the coupon applied to this cart.
     */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Calculate the cart subtotal (sum of item prices × quantities).
     */
    public function getSubtotal(): float
    {
        return $this->items->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });
    }

    /**
     * Calculate the discount amount based on the applied coupon.
     * Returns 0 if no coupon is applied.
     */
    public function getDiscount(): float
    {
        if (!$this->coupon) {
            return 0;
        }

        return $this->coupon->calculateDiscount($this->getSubtotal());
    }

    /**
     * Calculate the final cart total after applying discount.
     */
    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscount();

        return round(max($subtotal - $discount, 0), 2);
    }
}
