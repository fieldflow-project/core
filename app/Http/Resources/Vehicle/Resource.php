<?php

namespace App\Http\Resources\Vehicle;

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
			'id' => $this->id,
            'plateNumber' => $this->plate_number,
            'type' => $this->type,
            'capacityKg' => $this->capacity_kg,
            'fuelConsumptionPer100km' => $this->fuel_consumption_per_100km,
            'status' => $this->status,
            'is_active' => $this->isActive,

		]
    }
}
