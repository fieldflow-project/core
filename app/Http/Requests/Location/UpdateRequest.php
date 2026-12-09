<?php

declare(strict_type=1);

namespace App\Http\Requests\Location;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\LocationType;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return false;
    }

    public function rules(): array
    {
        return [
			'name' => ['required', 'string', 'max:255',],
			'type' => [Rule::enum(LocationType::class)],
			'address' => ['required', 'string', 'max:255',],
			'latitude' => ['required', 'numeric',],
			'longitude' => ['required', 'numeric',],
			'is_active' => ['nullable', 'boolean',],
        ];
    }
}
