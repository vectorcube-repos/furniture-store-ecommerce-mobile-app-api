<?php

namespace App\Http\Resources\Api\Categories;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryResource extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => SingleCategoryResource::collection($this->collection),
            'meta' => [
                'total' => $this->collection->count()
            ]
        ];
    }
}
