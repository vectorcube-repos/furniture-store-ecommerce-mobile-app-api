<?php

namespace App\Http\Resources\Api\Colors;

use Illuminate\Http\Resources\Json\JsonResource;

class SingleColorResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'color_code' => $this->color_code,
            'status' => $this->status,
        ];
    }
}