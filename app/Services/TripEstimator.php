<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\Vehicle;

/**
 * Сервис расчёта параметров рейса (расстояние, время, стоимость, топливо).
 */
class TripEstimator
{
    /** @var float Тариф за километр (руб/км) */
    private float $baseRatePerKm;

    /** @var float Коэффициент за килограмм груза (руб/кг) */
    private float $weightCoefficient;

    /** @var float Средняя скорость (км/ч) */
    private float $averageSpeedKmh;

    /** @var Location Пункт отправки */
    private Location $fromLocation;

    /** @var Location Пункт прибытия */
    private Location $toLocation;

    /** @var Vehicle|null Транспортное средство */
    private ?Vehicle $vehicle;

    /** @var float Вес груза */
    private float $weight;

    /** @var float Точность вычисления */
    private int $precision = 2;

    /**
     * @param  Location  $fromLocation  Локация отправления
     * @param  Location  $toLocation  Локация назначения
     * @param  float  $weight  Вес груза (кг)
     * @param  Vehicle|null  $vehicle  Транспорт (если уже назначен)
     */
    public function __construct(
        Location $fromLocation,
        Location $toLocation,
        float $weight,
        ?Vehicle $vehicle = null
    ) {
        $this->baseRatePerKm = (float) config('logistics.base_rate_per_km');
        $this->weightCoefficient = (float) config('logistics.weight_coefficient');
        $this->averageSpeedKmh = (float) config('logistics.average_speed_kmh');

        $this->fromLocation = $fromLocation;
        $this->toLocation = $toLocation;
        $this->vehicle = $vehicle;
        $this->weight = $weight;
    }

    private function estimateDistance(): float
    {
        if ($this->fromLocation->latitude === null
            || $this->fromLocation->longitude === null
            || $this->toLocation->latitude === null
            || $this->toLocation->longitude === null
        ) {
            throw new \InvalidArgumentException('Координаты не заданы.');
        }

        $earthRadius = 6371;

        // Перевод координат из градусов в радианы
        $lat1Rad = deg2rad($this->fromLocation->latitude);
        $lon1Rad = deg2rad($this->fromLocation->longitude);
        $lat2Rad = deg2rad($this->toLocation->latitude);
        $lon2Rad = deg2rad($this->toLocation->longitude);

        // Разница координат
        $deltaLat = $lat2Rad - $lat1Rad;
        $deltaLon = $lon2Rad - $lon1Rad;

        // Формула гаверсинуса
        $a = sin($deltaLat / 2) ** 2 +
             cos($lat1Rad) * cos($lat2Rad) * sin($deltaLon / 2) ** 2;

        $c = 2 * asin(min(1.0, sqrt($a))); // min(1.0, ...) защищает от ошибок округления float

        return $earthRadius * $c;
    }

    private function estimateDuration(float $distance): float
    {
        return round($distance / $this->averageSpeedKmh, $this->precision);
    }

    private function estimateCost(float $distance): float
    {
        return round($distance * $this->baseRatePerKm + $this->weight * $this->weightCoefficient, $this->precision);
    }

    private function estimateFuel(float $distance): ?float
    {
        if ($this->vehicle === null) {
            return null;
        }

        return round($distance / 100 * $this->vehicle->fuel_consumption_per_100km, $this->precision);
    }

    /**
     * Рассчитывает расстояние, время в пути, стоимость и расход топлива.
     *
     * @return array{distance: float, duration: float, cost: float, fuel: float|null}
     */
    public function estimate(): array
    {
        $distance = $this->estimateDistance();
        $duration = $this->estimateDuration($distance);
        $cost = $this->estimateCost($distance);
        $fuel = $this->estimateFuel($distance);

        return [
            'distance' => $distance,
            'duration' => $duration,
            'cost' => $cost,
            'fuel' => $fuel,
        ];
    }
}
