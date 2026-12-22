<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DriverStatus;
use App\Enums\TransportRequestStatus;
use App\Enums\TripStatus;
use App\Enums\VehicleStatus;
use App\Models\Driver;
use App\Models\RequestStatusHistory;
use App\Models\TransportRequest;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class TransportRequestStateMachine
{
    public function create(array $requestData, User $user): TransportRequest
    {
        return DB::transaction(function () use ($requestData, $user) {
            $requestData['created_by'] = $user->id;
            $requestData['status'] = TransportRequestStatus::NEW->value;

            $transportRequest = TransportRequest::query()->create($requestData);

            RequestStatusHistory::create([
                'transport_request_id' => $transportRequest->id,
                'from_status' => null,
                'to_status' => 'new',
                'changed_by' => $user->id,
            ]);

            return $transportRequest;
        });
    }

    public function plan(TransportRequest $request, User $user): TransportRequest
    {
        if ($request->status !== TransportRequestStatus::NEW->value) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }

        DB::transaction(function () use ($request, $user) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::PLANNED->value,
                'changed_by' => $user->id,
            ]);

            $tripEstimator = new TripEstimator(
                $request->fromLocation,
                $request->toLocation,
                $request->cargo_weight_kg,
            )->estimate();

            $request->update([
                'status' => TransportRequestStatus::PLANNED->value,
                'estimated_distance_km' => $tripEstimator['distance'],
                'estimated_cost' => $tripEstimator['cost'],
            ]);
        });

        return $request->refresh();
    }

    public function assign(TransportRequest $request, Vehicle $vehicle, Driver $driver, User $user): TransportRequest
    {
        if ($request->status !== TransportRequestStatus::PLANNED->value) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }

        if ($vehicle->status !== VehicleStatus::AVAILABLE->value) {
            throw new \DomainException("Неверный статус транспортного средства: {$vehicle->status}");
        }

        if ($driver->status !== DriverStatus::AVAILABLE->value) {
            throw new \DomainException("Неверный статус водителя: {$driver->status}");
        }

        if ($vehicle->capacity_kg < $request->cargo_weight_kg) {
            throw new \DomainException('Вес грузка превышает допустимый груз транспортного средства');
        }

        DB::transaction(function () use ($request, $user, $vehicle, $driver) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::ASSIGNED->value,
                'changed_by' => $user->id,
            ]);

            Trip::query()->create([
                'transport_request_id' => $request->id,
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'status' => TripStatus::ASSIGNED->value,
            ]);

            $vehicle->update([
                'status' => VehicleStatus::IN_USE->value,
            ]);

            $driver->update([
                'status' => DriverStatus::ON_TRIP->value,
            ]);

            $tripEstimator = new TripEstimator(
                $request->fromLocation,
                $request->toLocation,
                $request->cargo_weight_kg,
                $vehicle
            )->estimate();

            $request->update([
                'status' => TransportRequestStatus::ASSIGNED->value,
                'estimated_fuel_l' => $tripEstimator['fuel'],
                'assigned_dispatcher_id' => $user->id,
            ]);
        });

        return $request->refresh();
    }

    public function start(TransportRequest $request, User $user): TransportRequest
    {
        if ($request->status !== TransportRequestStatus::ASSIGNED->value) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }

        DB::transaction(function () use ($request, $user) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::IN_TRANSIT->value,
                'changed_by' => $user->id,
            ]);

            $trip = $request->trip;
            if ($trip) {
                $trip->update([
                    'status' => TripStatus::STARTED->value,
                    'started_at' => now(),
                ]);
            }

            $request->update(['status' => TransportRequestStatus::IN_TRANSIT->value]);
        });

        return $request->refresh();
    }

    public function complete(TransportRequest $request, array $data, User $user): TransportRequest
    {
        if ($request->status !== TransportRequestStatus::IN_TRANSIT->value) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }
        DB::transaction(function () use ($request, $user, $data) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::DELIVERED->value,
                'changed_by' => $user->id,
            ]);

            $trip = $request->trip;
            if ($trip) {
                $trip->update([
                    'status' => TripStatus::COMPLETED->value,
                    'completed_at' => now(),
                    'actual_distance_km' => $data['actual_distance_km'] ?? null,
                    'actual_fuel_l' => $data['actual_fuel_l'] ?? null,
                ]);
            }

            $request->update(['status' => TransportRequestStatus::DELIVERED->value]);
        });

        return $request->refresh();
    }

    public function close(TransportRequest $request, User $user): TransportRequest
    {
        if ($request->status !== TransportRequestStatus::DELIVERED->value) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }

        DB::transaction(function () use ($request, $user) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::CLOSED->value,
                'changed_by' => $user->id,
            ]);

            $request->update(['status' => TransportRequestStatus::CLOSED->value]);
        });

        return $request->refresh();
    }

    public function cancel(TransportRequest $request, User $user, ?string $comment = null): TransportRequest
    {
        if (! in_array($request->status, [
            TransportRequestStatus::NEW->value,
            TransportRequestStatus::PLANNED->value,
            TransportRequestStatus::ASSIGNED->value,
        ])
        ) {
            throw new \DomainException("Неверный статус заявки для перехода: {$request->status}");
        }

        DB::transaction(function () use ($request, $user, $comment) {
            RequestStatusHistory::create([
                'transport_request_id' => $request->id,
                'from_status' => $request->status,
                'to_status' => TransportRequestStatus::CANCELLED->value,
                'changed_by' => $user->id,
                'comment' => $comment,
            ]);

            if ($request->status === TransportRequestStatus::ASSIGNED->value) {
                $trip = $request->trip;
                if ($trip) {
                    $trip->vehicle->update(['status' => VehicleStatus::AVAILABLE->value]);
                    $trip->driver->update(['status' => DriverStatus::AVAILABLE->value]);
                    $trip->delete();
                }
            }

            $request->update(['status' => TransportRequestStatus::CANCELLED->value]);
        });

        return $request->refresh();
    }
}
