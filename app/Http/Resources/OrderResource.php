<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'address' => $this->whenLoaded('address', fn () => $this->address ? new AddressResource($this->address) : null),
            'subtotal' => number_format((float) $this->subtotal, 2, '.', ''),
            'shipping_fee' => number_format((float) $this->shipping_fee, 2, '.', ''),
            'total' => number_format((float) $this->total, 2, '.', ''),
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];

        if ($this->status === 'pending' && $this->relationLoaded('payment') && $this->payment) {
            $data['payment'] = [
                'razorpay_order_id' => $this->payment->razorpay_order_id,
                'amount_paise' => (int) round((float) $this->payment->amount * 100),
                'razorpay_key_id' => config('razorpay.key_id'),
            ];
        }

        return $data;
    }
}
