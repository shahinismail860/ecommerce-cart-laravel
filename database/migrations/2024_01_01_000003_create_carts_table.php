<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to create the carts table.
 * Uses session-based user identification for simplicity.
 * Each cart can have one coupon applied at a time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('user_identifier')->index();                // Session ID or user identifier
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete(); // Applied coupon
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
