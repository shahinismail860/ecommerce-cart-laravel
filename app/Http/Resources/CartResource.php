<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource for transforming Cart model data.
 * Includes items, coupon info, and calculated totals.
 */
class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'items'       => CartItemResource::collection($this->whenLoaded('items')),
            'coupon'      => $this->when($this->coupon, function () {
                return [
                    'code'  => $this->coupon->code,
                    'type'  => $this->coupon->type,
                    'value' => (float) $this->coupon->value,
                ];
            }),
            'summary'     => [
                'subtotal'    => $this->getSubtotal(),
                'discount'    => $this->getDiscount(),
                'total'       => $this->getTotal(),
                'items_count' => $this->items->sum('quantity'),
            ],
            'created_at'  => $this->created_at?->toISOString(),
            'updated_at'  => $this->updated_at?->toISOString(),
        ];
    }
}
