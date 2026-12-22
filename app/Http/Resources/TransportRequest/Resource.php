<?php

declare(strict_types=1);

namespace App\Http\Resources\TransportRequest;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Resource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'counterparty_id' => $this->counterparty_id,
            'contract_id' => $this->contract_id,
            'cargo_type_id' => $this->cargo_type_id,
            'from_location_id' => $this->from_location_id,
            'to_location_id' => $this->to_location_id,
            'cargo_weight_kg' => (float) $this->cargo_weight_kg,
            'cargo_description' => $this->cargo_description,
            'priority' => $this->priority,
            'requested_pickup_at' => $this->requested_pickup_at?->toIso8601String(),
            'requested_delivery_at' => $this->requested_delivery_at?->toIso8601String(),
            'status' => $this->status,
            'created_by' => $this->created_by,
            'assigned_dispatcher_id' => $this->assigned_dispatcher_id,
            'estimated_distance_km' => $this->estimated_distance_km !== null ? (float) $this->estimated_distance_km : null,
            'estimated_cost' => $this->estimated_cost !== null ? (float) $this->estimated_cost : null,
            'estimated_fuel_l' => $this->estimated_fuel_l !== null ? (float) $this->estimated_fuel_l : null,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),

            // Вложенные связи (подгружаются, если eager loaded)
            'counterparty' => $this->whenLoaded('counterparty', fn () => [
                'id' => $this->counterparty->id,
                'name' => $this->counterparty->name,
                'inn' => $this->counterparty->inn,
            ]),
            'cargo_type' => $this->whenLoaded('cargoType', fn () => [
                'id' => $this->cargoType->id,
                'name' => $this->cargoType->name,
            ]),
            'from_location' => $this->whenLoaded('fromLocation', fn () => [
                'id' => $this->fromLocation->id,
                'name' => $this->fromLocation->name,
                'latitude' => $this->fromLocation->latitude !== null ? (float) $this->fromLocation->latitude : null,
                'longitude' => $this->fromLocation->longitude !== null ? (float) $this->fromLocation->longitude : null,
            ]),
            'to_location' => $this->whenLoaded('toLocation', fn () => [
                'id' => $this->toLocation->id,
                'name' => $this->toLocation->name,
                'latitude' => $this->toLocation->latitude !== null ? (float) $this->toLocation->latitude : null,
                'longitude' => $this->toLocation->longitude !== null ? (float) $this->toLocation->longitude : null,
            ]),
            'trip' => $this->whenLoaded('trip', fn () => $this->trip ? [
                'id' => $this->trip->id,
                'vehicle_id' => $this->trip->vehicle_id,
                'driver_id' => $this->trip->driver_id,
                'status' => $this->trip->status,
                'started_at' => $this->trip->started_at?->toIso8601String(),
                'completed_at' => $this->trip->completed_at?->toIso8601String(),
                'actual_distance_km' => $this->trip->actual_distance_km !== null ? (float) $this->trip->actual_distance_km : null,
                'actual_fuel_l' => $this->trip->actual_fuel_l !== null ? (float) $this->trip->actual_fuel_l : null,
            ] : null),
            'status_history' => $this->whenLoaded('statusHistory', fn () => $this->statusHistory->map(fn ($h) => [
                'from_status' => $h->from_status,
                'to_status' => $h->to_status,
                'changed_by' => $h->changed_by,
                'comment' => $h->comment,
                'created_at' => $h->created_at?->toIso8601String(),
            ])),
        ];
    }
}
