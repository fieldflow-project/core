<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Models\Counterparty;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    public function definition(): array
    {
        return [
            'counterparty_id' => Counterparty::factory(),
            'number' => $this->faker->unique()->numerify('ДОГ-####/####'),
            'signed_at' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
            'valid_until' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d H:i:s'),
            'amount_limit' => $this->faker->randomFloat(2, 100000, 5000000),
            'status' => $this->faker->randomElement(ContractStatus::cases()),
        ];
    }
}
