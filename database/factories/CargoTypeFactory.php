<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CargoType;
use Illuminate\Database\Eloquent\Factories\Factory;

class CargoTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->company(),
            'is_hazardous' => false,
        ];
    }
	
    public function hazardous(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_hazardous' => true,
        ]);
    }
}
