<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to create the coupons table.
 * Supports both flat and percentage discount types
 * with optional minimum cart total and maximum discount limits.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();                          // Unique coupon code (e.g., FLAT50, SAVE10)
            $table->enum('type', ['flat', 'percentage']);               // Discount type: flat amount or percentage
            $table->decimal('value', 10, 2);                           // Discount value (amount for flat, % for percentage)
            $table->decimal('min_cart_total', 10, 2)->nullable();       // Minimum cart subtotal required to apply coupon
            $table->decimal('max_discount', 10, 2)->nullable();        // Maximum discount cap (useful for % coupons)
            $table->boolean('is_active')->default(true);               // Whether coupon is currently active
            $table->timestamp('expires_at')->nullable();               // Expiry date (null = no expiry)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
