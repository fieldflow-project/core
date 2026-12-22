<?php

declare(strict_types=1);

namespace App\Http\Requests\TransportRequest;

use App\Enums\TransportRequestPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'counterparty_id' => [
                'required',
                'integer',
                // Контрагент должен существовать и быть активным
                Rule::exists('counterparties', 'id')->where('is_active', true),
            ],
            'contract_id' => [
                'nullable',
                'integer',
                // Договор должен принадлежать тому же контрагенту
                Rule::exists('contracts', 'id')->where('counterparty_id', $this->counterparty_id),
            ],
            'cargo_type_id' => [
                'required',
                'integer',
                Rule::exists('cargo_types', 'id'),
            ],
            'from_location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id'),
            ],
            'to_location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id'),
            ],
            'cargo_weight_kg' => ['required', 'numeric', 'min:0.01'],
            'cargo_description' => ['nullable', 'string', 'max:1000'],
            'priority' => ['required', Rule::enum(TransportRequestPriority::class)],
            'requested_pickup_at' => ['required', 'date'],
            'requested_delivery_at' => ['required', 'date', 'after:requested_pickup_at'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'counterparty_id.exists' => 'Контрагент не найден или неактивен.',
            'contract_id.exists' => 'Договор не найден или не принадлежит выбранному контрагенту.',
            'requested_delivery_at.after' => 'Дата доставки должна быть позже даты забора.',
        ];
    }
}
