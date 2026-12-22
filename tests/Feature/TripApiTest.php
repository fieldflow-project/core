<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DriverStatus;
use App\Enums\TripStatus;
use App\Enums\VehicleStatus;
use App\Models\Driver;
use App\Models\TransportRequest;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Services\TransportRequestStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripApiTest extends ApiTestCase
{

    public function test_trip_belongs_to_transport_request(): void
    {
        $trip = Trip::factory()->create();

        $this->assertInstanceOf(TransportRequest::class, $trip->transportRequest);
    }

    public function test_trip_belongs_to_vehicle(): void
    {
        $trip = Trip::factory()->create();

        $this->assertInstanceOf(Vehicle::class, $trip->vehicle);
    }

    public function test_trip_belongs_to_driver(): void
    {
        $trip = Trip::factory()->create();

        $this->assertInstanceOf(Driver::class, $trip->driver);
    }

    public function test_trip_is_created_on_assign(): void
    {
        $stateMachine = app(TransportRequestStateMachine::class);
        $user = \App\Models\User::factory()->create(['role' => 'dispatcher']);

        $request = TransportRequest::factory()->create(['status' => 'planned']);
        $vehicle = Vehicle::factory()->create(['status' => VehicleStatus::AVAILABLE->value, 'capacity_kg' => 5000]);
        $driver = Driver::factory()->create(['status' => DriverStatus::AVAILABLE->value]);

        $stateMachine->assign($request, $vehicle, $driver, $user);

        $this->assertDatabaseHas('trips', [
            'transport_request_id' => $request->id,
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
            'status' => TripStatus::ASSIGNED->value,
        ]);
    }

    public function test_trip_status_changes_on_start_and_complete(): void
    {
        $stateMachine = app(TransportRequestStateMachine::class);
        $user = \App\Models\User::factory()->create(['role' => 'dispatcher']);

        $request = TransportRequest::factory()->create(['status' => 'planned']);
        $vehicle = Vehicle::factory()->create(['status' => VehicleStatus::AVAILABLE->value, 'capacity_kg' => 5000]);
        $driver = Driver::factory()->create(['status' => DriverStatus::AVAILABLE->value]);

        $stateMachine->assign($request, $vehicle, $driver, $user);
        $trip = Trip::where('transport_request_id', $request->id)->first();

        $stateMachine->start($request->fresh(), $user);
        $this->assertEquals(TripStatus::STARTED->value, $trip->fresh()->status);
        $this->assertNotNull($trip->fresh()->started_at);

        $stateMachine->complete($request->fresh(), [
            'actual_distance_km' => 640,
            'actual_fuel_l' => 160,
        ], $user);
        $this->assertEquals(TripStatus::COMPLETED->value, $trip->fresh()->status);
        $this->assertNotNull($trip->fresh()->completed_at);
        $this->assertEquals(640, $trip->fresh()->actual_distance_km);
        $this->assertEquals(160, $trip->fresh()->actual_fuel_l);
    }

    public function test_trip_is_deleted_on_cancel_from_assigned(): void
    {
        $stateMachine = app(TransportRequestStateMachine::class);
        $user = \App\Models\User::factory()->create(['role' => 'dispatcher']);

        $request = TransportRequest::factory()->create(['status' => 'planned']);
        $vehicle = Vehicle::factory()->create(['status' => VehicleStatus::AVAILABLE->value, 'capacity_kg' => 5000]);
        $driver = Driver::factory()->create(['status' => DriverStatus::AVAILABLE->value]);

        $stateMachine->assign($request, $vehicle, $driver, $user);
        $this->assertDatabaseHas('trips', ['transport_request_id' => $request->id]);

        $stateMachine->cancel($request->fresh(), $user);

        $this->assertDatabaseMissing('trips', ['transport_request_id' => $request->id]);
    }
}