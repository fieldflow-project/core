<?php

declare(strict_types=1);

namespace App\Http\Requests\Counterparty;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', ], 
			'inn' => ['nullable', 'string', 'max:12', 'unique:counterparties,inn'], 
			'contract_person' => ['nullable', 'string', 'max:255', ], 
			'phone' => ['nullable', 'string', 'max:20', ], 
			'email' => ['nullable', 'string', 'max:255', ], 
			'address' => ['required', 'string', 'max:255', ], 
			'is_active' => ['boolean', ],
        ];
    }
}
