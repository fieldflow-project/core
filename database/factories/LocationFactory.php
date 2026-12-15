<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\LocationType;

class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'type' => $this->faker->randomElement(LocationType::cases()),
			'address' => $this->faker->address(),
			'latitude' => $this->faker->latitude(),
			'longitude' => $this->faker->longitude(),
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
