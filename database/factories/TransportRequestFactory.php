<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransportRequestPriority;
use App\Enums\TransportRequestStatus;
use App\Models\CargoType;
use App\Models\Counterparty;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransportRequestFactory extends Factory
{
    public function definition(): array
    {
        $pickupAt = $this->faker->dateTimeBetween('now', '+1 week');
        $deliveryAt = (clone $pickupAt)->modify('+1 day');

        return [
            'counterparty_id' => Counterparty::factory(),
            'contract_id' => null, // можно не указывать (nullable)
            'cargo_type_id' => CargoType::factory(),
            'from_location_id' => Location::factory(),
            'to_location_id' => Location::factory(),
            'cargo_weight_kg' => $this->faker->randomFloat(2, 100, 5000),
            'cargo_description' => $this->faker->sentence(),
            'priority' => $this->faker->randomElement(TransportRequestPriority::cases()),
            'requested_pickup_at' => $pickupAt,
            'requested_delivery_at' => $deliveryAt,
            'status' => TransportRequestStatus::NEW->value,
            'created_by' => User::factory(),
            'assigned_dispatcher_id' => null,
            'estimated_distance_km' => null,
            'estimated_cost' => null,
            'estimated_fuel_l' => null,
            'notes' => null,
        ];
    }

    /**
     * Заявка в статусе planned.
     */
    public function planned(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::PLANNED->value,
            'estimated_distance_km' => 635.5,
            'estimated_cost' => 33775.0,
        ]);
    }

    /**
     * Заявка в статусе assigned.
     */
    public function assigned(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::ASSIGNED->value,
            'estimated_distance_km' => 635.5,
            'estimated_cost' => 33775.0,
            'estimated_fuel_l' => 158.75,
        ]);
    }

    /**
     * Заявка в статусе in_transit.
     */
    public function inTransit(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::IN_TRANSIT->value,
            'estimated_distance_km' => 635.5,
            'estimated_cost' => 33775.0,
            'estimated_fuel_l' => 158.75,
        ]);
    }

    /**
     * Заявка в статусе delivered.
     */
    public function delivered(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::DELIVERED->value,
            'estimated_distance_km' => 635.5,
            'estimated_cost' => 33775.0,
            'estimated_fuel_l' => 158.75,
        ]);
    }

    /**
     * Заявка в статусе closed.
     */
    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::CLOSED->value,
            'estimated_distance_km' => 635.5,
            'estimated_cost' => 33775.0,
            'estimated_fuel_l' => 158.75,
        ]);
    }

    /**
     * Заявка в статусе cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => TransportRequestStatus::CANCELLED->value,
        ]);
    }
}
