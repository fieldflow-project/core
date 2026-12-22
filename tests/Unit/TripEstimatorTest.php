<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Location;
use App\Models\Vehicle;
use App\Services\TripEstimator;
use InvalidArgumentException;
use Tests\TestCase;

class TripEstimatorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Фиксируем конфиг, чтобы тесты не зависели от значений в config/logistics.php
        config()->set('logistics.average_speed_kmh', 60);
        config()->set('logistics.base_rate_per_km', 50);
        config()->set('logistics.weight_coefficient', 2);
    }

    private function makeLocation(float $lat, float $lon): Location
    {
        $location = new Location();
        $location->latitude = $lat;
        $location->longitude = $lon;

        return $location;
    }

    private function makeVehicle(float $fuelPer100Km): Vehicle
    {
        $vehicle = new Vehicle();
        $vehicle->fuel_consumption_per_100km = $fuelPer100Km;

        return $vehicle;
    }

    public function test_estimate_distance_moscow_to_spb(): void
    {
        // Москва: 55.7558, 37.6173; Санкт-Петербург: 59.9343, 30.3351
        $from = $this->makeLocation(55.7558, 37.6173);
        $to = $this->makeLocation(59.9343, 30.3351);

        $estimator = new TripEstimator($from, $to, 1000);
        $result = $estimator->estimate();

        // Реальное расстояние ~635 км, допуск ±5 км
        $this->assertEqualsWithDelta(635, $result['distance'], 5);
    }

    public function test_estimate_duration(): void
    {
        $from = $this->makeLocation(55.7558, 37.6173);
        $to = $this->makeLocation(59.9343, 30.3351);

        $estimator = new TripEstimator($from, $to, 1000);
        $result = $estimator->estimate();

        // 635 км / 60 км/ч ≈ 10.58 ч
        $this->assertEqualsWithDelta(10.58, $result['duration'], 0.1);
    }

    public function test_estimate_cost(): void
    {
        $from = $this->makeLocation(55.7558, 37.6173);
        $to = $this->makeLocation(59.9343, 30.3351);

        $estimator = new TripEstimator($from, $to, 1000);
        $result = $estimator->estimate();

        // cost = distance * 50 + 1000 * 2 = ~635*50 + 2000 ≈ 33750
        $expected = $result['distance'] * 50 + 1000 * 2;
        $this->assertEqualsWithDelta($expected, $result['cost'], 1);
    }

    public function test_estimate_fuel_with_vehicle(): void
    {
        $from = $this->makeLocation(55.7558, 37.6173);
        $to = $this->makeLocation(59.9343, 30.3351);
        $vehicle = $this->makeVehicle(25);

        $estimator = new TripEstimator($from, $to, 1000, $vehicle);
        $result = $estimator->estimate();

        // fuel = distance / 100 * 25 ≈ 158.75
        $expected = $result['distance'] / 100 * 25;
        $this->assertEqualsWithDelta($expected, $result['fuel'], 0.01);
    }

    public function test_estimate_fuel_is_null_without_vehicle(): void
    {
        $from = $this->makeLocation(55.7558, 37.6173);
        $to = $this->makeLocation(59.9343, 30.3351);

        $estimator = new TripEstimator($from, $to, 1000);
        $result = $estimator->estimate();

        $this->assertNull($result['fuel']);
    }

    public function test_estimate_throws_exception_when_coordinates_missing(): void
    {
        $from = new Location(); // latitude/longitude = null
        $to = $this->makeLocation(59.9343, 30.3351);

        $this->expectException(InvalidArgumentException::class);

        $estimator = new TripEstimator($from, $to, 1000);
        $estimator->estimate();
    }
}