<?php

namespace App\Exceptions;

use Exception;

/**
 * Exception thrown when an invalid, expired, or inactive coupon
 * is applied to a cart.
 */
class InvalidCouponException extends Exception
{
    public function __construct(string $message = 'The coupon is invalid or has expired.')
    {
        parent::__construct($message, 422);
    }
}
