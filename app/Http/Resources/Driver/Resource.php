<?php

declare(strict_types=1);

namespace App\Http\Resources\Driver;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Resource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'fullName' => $this->full_name,
            'phone' => $this->phone,
            'licenseNumber' => $this->license_number,
            'licenseCategory' => $this->license_category,
            'status' => $this->status,
        ];
    }
}
