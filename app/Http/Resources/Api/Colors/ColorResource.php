<?php

namespace App\Http\Resources\Api\Colors;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\Api\Colors\SingleColorResource;

class ColorResource extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => SingleColorResource::collection($this->collection),
        ];
    }
}