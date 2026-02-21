<?php

namespace App\Http\Resources\Api\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Colors\ColorResource;
use App\Http\Resources\Api\Materials\MaterialResource;
use App\Http\Resources\Api\Categories\CategoryResource;

class ProductDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'photo' => $this->getFirstMediaUrl('photo'),
            'categories' => CategoryResource::collection($this->categories),
            'materials' => MaterialResource::collection($this->materials),
            'colors' => ColorResource::collection($this->colors),
        ];
    }
}
