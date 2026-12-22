<?php

declare(strict_types=1);

namespace App\Http\Requests\TransportRequest;

use Illuminate\Foundation\Http\FormRequest;

class CompleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'actual_distance_km' => ['nullable', 'numeric', 'min:0'],
            'actual_fuel_l' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
