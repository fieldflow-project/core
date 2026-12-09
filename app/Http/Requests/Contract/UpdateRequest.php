<?php

declare(strict_type=1);

namespace App\Http\Requests\Contract;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Enums\ContractStatus;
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
			'number' => ['required', 'numeric', ],
			'signed_at' => ['required', 'datetime', ],
			'valid_until' => ['required', 'string', 'max:250',],
			'amount_limit' => ['required', 'string', 'max:250',],
			'status' => [Rule::enum(ContractStatus::class)],
		];
    }
}
