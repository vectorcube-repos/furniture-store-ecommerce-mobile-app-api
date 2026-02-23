<?php

namespace App\Http\Resources;

use App\Http\Resources\Api\Products\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product' => new ProductResource($this->product),
            'quantity' => $this->quantity,
            'unit_price' => number_format((float) $this->unit_price, 2, '.', ''),
            'total' => number_format((float) $this->subtotal, 2, '.', ''),
            'created_at' => $this->created_at
        ];
    }
}
