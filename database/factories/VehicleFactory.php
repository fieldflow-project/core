<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plate_number' => $this->faker->unique()->numerify('РОМ ####'),
            'type' => $this->faker->randomElement(VehicleType::cases()),
            'capacity_kg' => $this->faker->randomFloat(2, 1000, 20000),
            'fuel_consumption_per_100km' => $this->faker->randomFloat(2, 5, 50),
            'status' => $this->faker->randomElement(VehicleStatus::cases()),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
