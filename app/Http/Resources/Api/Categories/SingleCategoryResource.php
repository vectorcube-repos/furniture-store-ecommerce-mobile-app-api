<?php

namespace App\Http\Resources\Api\Categories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->getFirstMediaUrl('icon'),
            'total_products' => $this->products->count(),
        ];
    }
}
