<?php

declare(strict_types=1);

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OverdueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'counterparty' => $this->whenLoaded('counterparty', fn () => $this->counterparty?->name),
            'from_location' => $this->whenLoaded('fromLocation', fn () => $this->fromLocation?->name),
            'to_location' => $this->whenLoaded('toLocation', fn () => $this->toLocation?->name),
            'requested_delivery_at' => $this->requested_delivery_at?->toIso8601String(),
            'status' => $this->status,
        ];
    }
}
