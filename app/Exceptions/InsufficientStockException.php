<?php

namespace App\Exceptions;

use Exception;

/**
 * Exception thrown when attempting to add more items to the cart
 * than the available product stock.
 */
class InsufficientStockException extends Exception
{
    protected $availableStock;
    protected $requestedQuantity;

    public function __construct(int $requestedQuantity, int $availableStock, string $productName = '')
    {
        $this->requestedQuantity = $requestedQuantity;
        $this->availableStock = $availableStock;

        $message = "Insufficient stock for product '{$productName}'. "
                 . "Requested: {$requestedQuantity}, Available: {$availableStock}.";

        parent::__construct($message, 422);
    }

    public function getAvailableStock(): int
    {
        return $this->availableStock;
    }

    public function getRequestedQuantity(): int
    {
        return $this->requestedQuantity;
    }
}
