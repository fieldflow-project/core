<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\DriverStatus;
use App\Enums\DriverLicenseCategory;
use App\Models\User;

class DriverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'license_number' => $this->faker->unique()->numerify('##########'),
            'license_category' => $this->faker->randomElement(DriverLicenseCategory::cases()),
            'status' => $this->faker->randomElement(DriverStatus::cases()),
        ];
    }
}
