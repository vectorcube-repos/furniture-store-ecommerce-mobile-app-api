<?php

namespace App\Http\Resources\Api\Materials;

use Illuminate\Http\Resources\Json\JsonResource;

class SingleMaterialResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status,
        ];
    }
}