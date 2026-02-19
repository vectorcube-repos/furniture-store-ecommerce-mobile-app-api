<?php

namespace App\Http\Resources\Api\Products;

use Illuminate\Http\Resources\Json\JsonResource;

class SingleProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'photo' => $this->getFirstMediaUrl('photo', 'thumbnail'),
            'is_favorite' => false,
        ];
    }
}
