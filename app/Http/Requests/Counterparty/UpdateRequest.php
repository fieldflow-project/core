<?php

declare(strict_types=1);

namespace App\Http\Requests\Counterparty;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateRequest extends StoreRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
		$counterpartyId = $this->route('counterparty')->id;
		
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255', ], 
			'inn' => ['nullable', 'string', 'max:12', Rule::unique('counterparties', 'inn')->ignore($counterpartyId)], 
			'contract_person' => ['nullable', 'string', 'max:255', ], 
			'phone' => ['nullable', 'string', 'max:20', ], 
			'email' => ['nullable', 'string', 'max:255', ], 
			'address' => ['required', 'string', 'max:255', ], 
			'is_active' => ['boolean', ],
        ];
    }
}