<?php

declare(strict_types=1);

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleLoadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plate_number' => $this->plate_number,
            'status' => $this->status,
            'capacity_kg' => (float) $this->capacity_kg,
            'active_trips_count' => $this->active_trips_count ?? 0,
        ];
    }
}
