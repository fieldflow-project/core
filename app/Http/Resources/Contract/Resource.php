<?php

declare(strict_types=1);

namespace App\Http\Resources\Contract;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Resource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'counterparty_id' => $this->counterparty_id,
            'number' => $this->number,
            'signed_at' => $this->signed_at?->toIso8601String(),
            'valid_until' => $this->valid_until?->toIso8601String(),
            'amount_limit' => (float) $this->amount_limit,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
