<?php

namespace App\Http\Resources\Api\Categories;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->getFirstMediaUrl('icon', 'thumbnail'),
            'products_count' => $this->products_count,
        ];     
    }
}
