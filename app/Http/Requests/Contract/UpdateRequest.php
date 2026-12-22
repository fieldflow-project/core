<?php

declare(strict_types=1);

namespace App\Http\Requests\Contract;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ContractStatus;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
			'counterparty_id' => ['required', 'numeric', Rule::exists('counterparties', 'id'),],
			'number' => ['required', 'string', ],
			'signed_at' => ['required', 'date', ],
			'valid_until' => ['required', 'date', 'after:signed_at', ],
			'amount_limit' => ['required', 'numeric', ],
			'status' => ['required', Rule::enum(ContractStatus::class)],
		];
    }
}
