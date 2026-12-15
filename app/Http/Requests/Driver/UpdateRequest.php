<?php

declare(strict_types=1);

namespace App\Http\Requests\Driver;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\DriverStatus;
use App\Enums\DriverLicenseCategory;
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
			'license_number' => ['required', 'string', 'max:100',],
			'license_category' => Rule::enum(DriverLicenseCategory::class),
			'status' => [Rule::enum(DriverStatus::class)],
        ];
    }
}
