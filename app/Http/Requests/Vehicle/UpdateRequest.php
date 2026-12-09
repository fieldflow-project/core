<?php

declare(strict_type=1);

namespace App\Http\Requests\Vehicle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\VehicleType;
use App\Enums\VehicleStatus;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
		$vehicleId = $this->route('vehicle')->id;

        return [
            'plate_number' => ['required', 'string', 'max:255', Rule::unique('plate_number')->ignore($vehicleId)],
            'type' => [Rule::enum(VehicleType::class)],
            'capacity_kg' => ['required', 'numeric', ],
            'fuel_consumption_per_100km' => ['required', 'numeric', ],
            'status' => [Rule::enum(VehicleStatus::class)],
            'is_active' => ['nullable', 'boolean', ],
        ];
    }
}
