<?php

namespace App\Http\Resources\Api\Categories;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        $iconUrl = $this->getFirstMediaUrl('icon', 'thumbnail');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $iconUrl ? url($iconUrl) : null,
            'products_count' => $this->products_count ?? null,
        ];
    }
}
