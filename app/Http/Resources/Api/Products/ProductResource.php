<?php

namespace App\Http\Resources\Api\Products;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
{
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
            'description' => $this->description,
            'price' => $this->price,
            'photo' => $this->getFirstMediaUrl('photo', 'thumbnail'),
            'is_favorite' => $isFavorite,
        ];
    }
}
