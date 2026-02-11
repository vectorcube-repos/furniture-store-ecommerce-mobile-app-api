<?php

namespace App\Http\Resources\Api\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleProductDetailsResource extends JsonResource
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
            'gallery' => $this->getMedia('gallery')->map(function ($media) {
                return $media->getUrl();
            }),

            'categories' => $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name
                ];
            }),
            'materials' => $this->materials->map(function ($material) {
                return [
                    'id' => $material->id,
                    'name' => $material->name
                ];
            }),
            'colors' => $this->colors->map(function ($color) {
                return [
                    'id' => $color->id,
                    'name' => $color->name
                ];
            })
        ];
    }
}
