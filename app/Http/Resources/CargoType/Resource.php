<?php

declare(strict_types=1);

namespace App\Http\Resources\CargoType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Resource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'isHazardous' => $this->is_hazardous,
        ];
    }
}
