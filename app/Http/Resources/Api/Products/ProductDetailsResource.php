<?php

namespace App\Http\Resources\Api\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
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
        static $favoriteIds = null;
        if ($favoriteIds === null && Auth::check()) {
            $favoriteIds = Auth::user()->favoriteProducts()->pluck('product_id')->all();
        }
        $isFavorite = $favoriteIds !== null && in_array($this->id, $favoriteIds);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'photo' => $this->getFirstMediaUrl('photo'),
            'is_favorite' => $isFavorite,
            'categories' => CategoryResource::collection($this->categories),
            'materials' => MaterialResource::collection($this->materials),
            'colors' => ColorResource::collection($this->colors),
        ];
    }
}
