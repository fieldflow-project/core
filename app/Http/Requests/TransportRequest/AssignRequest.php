<?php

declare(strict_types=1);

namespace App\Http\Requests\TransportRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // проверка прав — в TransportRequestPolicy
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => [
                'required',
                'integer',
                Rule::exists('vehicles', 'id')->where('status', 'available'),
            ],
            'driver_id' => [
                'required',
                'integer',
                Rule::exists('drivers', 'id')->where('status', 'available'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.exists' => 'Транспорт не найден или недоступен.',
            'driver_id.exists' => 'Водитель не найден или недоступен.',
        ];
    }
}
