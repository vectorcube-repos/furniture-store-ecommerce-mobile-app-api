<?php

namespace App\Http\Resources\Api\Materials;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\Api\Materials\SingleMaterialResource;

class MaterialResource extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => SingleMaterialResource::collection($this->collection),
        ];
    }
}