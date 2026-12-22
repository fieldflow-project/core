<?php

declare(strict_types=1);

namespace App\Http\Requests\CargoType;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', ],
			'description' => ['required', 'string', 'max:500', ],
			'is_hazardous' => ['nullable', 'boolean', ],
        ];
    }
}
