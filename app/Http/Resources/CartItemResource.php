<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource for transforming CartItem model data.
 * Includes the related product information and line total.
 */
class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'product_id' => $this->product_id,
            'product'    => [
                'id'    => $this->product->id,
                'name'  => $this->product->name,
                'price' => (float) $this->product->price,
                'stock' => $this->product->stock,
            ],
            'quantity'   => $this->quantity,
            'unit_price' => (float) $this->unit_price,
            'line_total' => $this->getLineTotal(),
        ];
    }
}
