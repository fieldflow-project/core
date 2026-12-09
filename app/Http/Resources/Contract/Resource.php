<?php

declare(strict_type=1);

namespace App\Http\Resources\Contract;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Resource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
			'counterparty_id' => ['required', 'numeric', ],
			'number' => ['required', 'numeric', ],
			'signed_at' => ['required', 'datetime', ],
			'valid_until' => ['required', 'string', 'max:250',],
			'amount_limit' => ['required', 'string', 'max:250',],
			'status' => ['required', 'string', 'max:15',],
		];
    }
}
