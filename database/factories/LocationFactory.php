<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\LocationType;
use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'type' => $this->faker->randomElement(LocationType::cases()),
            'address' => $this->faker->address(),
            'latitude' => $this->faker->latitude(55, 60),
            'longitude' => $this->faker->longitude(30, 40),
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
