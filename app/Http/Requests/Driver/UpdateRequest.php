<?php

declare(strict_type=1);

namespace App\Http\Requests\Driver;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\DriverStatus;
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
			'user_id' => ['required', 'numeric', Rule::exists('users', 'id'),],
			'full_name' => ['required', 'string', 'max:255',],
			'phone' => ['required', 'string', 'max:50',],
			'licenseNumber' => ['required', 'string', 'max:100',],
			'licenseCategory' => $this->license_category,
			'status' => [Rule::enum(DriverStatus::class)],
        ];
    }
}
