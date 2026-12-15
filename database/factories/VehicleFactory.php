<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Vehicle;
use App\Enums\VehicleType;
use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plate_number' => $this->faker->unique()->numerify('РОМ ####'),
            'type' => $this->faker->randomElement(VehicleType::cases()),
            'capacity_kg' => $this->faker->randomFloat(),
            'fuel_consumption_per_100km' => $this->faker->randomFloat(),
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
