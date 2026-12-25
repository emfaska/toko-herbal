<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'order_id'     => $this->order_id,
            'product_id'   => $this->product_id,
            'product'      => new ProductResource($this->whenLoaded('product')),
            'product_name' => $this->product_name,
            'price'        => (float) $this->price,
            'quantity'     => (int) $this->quantity,
            'subtotal'     => (float) $this->subtotal,
            'is_available' => (bool) ($this->is_available ?? true),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
