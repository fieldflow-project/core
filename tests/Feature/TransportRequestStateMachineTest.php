<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DriverStatus;
use App\Enums\TransportRequestStatus;
use App\Enums\TripStatus;
use App\Enums\VehicleStatus;
use App\Models\Driver;
use App\Models\Location;
use App\Models\RequestStatusHistory;
use App\Models\TransportRequest;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\TransportRequestStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransportRequestStateMachineTest extends TestCase
{
    use RefreshDatabase;

    private TransportRequestStateMachine $stateMachine;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->stateMachine = app(TransportRequestStateMachine::class);
        $this->user = User::factory()->create(['role' => 'dispatcher']);
    }

    private function makeRequest(string $status = 'new'): TransportRequest
    {
        $from = Location::factory()->create(['latitude' => 55.7558, 'longitude' => 37.6173]);
        $to = Location::factory()->create(['latitude' => 59.9343, 'longitude' => 30.3351]);

        return TransportRequest::factory()->create([
            'status' => $status,
            'from_location_id' => $from->id,
            'to_location_id' => $to->id,
            'cargo_weight_kg' => 1000,
        ]);
    }

    private function makeVehicle(float $capacity = 5000): Vehicle
    {
        return Vehicle::factory()->create([
            'status' => VehicleStatus::AVAILABLE->value,
            'capacity_kg' => $capacity,
            'fuel_consumption_per_100km' => 25,
        ]);
    }

    private function makeDriver(): Driver
    {
        return Driver::factory()->create([
            'status' => DriverStatus::AVAILABLE->value,
        ]);
    }

    // --- plan ---

    public function test_plan_moves_request_to_planned_and_calculates(): void
    {
        $request = $this->makeRequest('new');

        $result = $this->stateMachine->plan($request, $this->user);

        $this->assertEquals(TransportRequestStatus::PLANNED->value, $result->status);
        $this->assertGreaterThan(0, $result->estimated_distance_km);
        $this->assertGreaterThan(0, $result->estimated_cost);
        $this->assertNull($result->estimated_fuel_l);

        $this->assertDatabaseHas('request_status_history', [
            'transport_request_id' => $request->id,
            'from_status' => 'new',
            'to_status' => 'planned',
            'changed_by' => $this->user->id,
        ]);
    }

    public function test_plan_throws_exception_for_wrong_status(): void
    {
        $request = $this->makeRequest('planned');

        $this->expectException(\DomainException::class);

        $this->stateMachine->plan($request, $this->user);
    }

    // --- assign ---

    public function test_assign_creates_trip_and_updates_vehicle_driver(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $result = $this->stateMachine->assign($request, $vehicle, $driver, $this->user);

        $this->assertEquals(TransportRequestStatus::ASSIGNED->value, $result->status);
        $this->assertEquals($this->user->id, $result->assigned_dispatcher_id);
        $this->assertNotNull($result->estimated_fuel_l);

        $this->assertDatabaseHas('trips', [
            'transport_request_id' => $request->id,
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
            'status' => TripStatus::ASSIGNED->value,
        ]);

        $this->assertEquals(VehicleStatus::IN_USE->value, $vehicle->fresh()->status);
        $this->assertEquals(DriverStatus::ON_TRIP->value, $driver->fresh()->status);

        $this->assertDatabaseHas('request_status_history', [
            'transport_request_id' => $request->id,
            'from_status' => 'planned',
            'to_status' => 'assigned',
        ]);
    }

    public function test_assign_throws_if_vehicle_not_available(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $vehicle->update(['status' => VehicleStatus::MAINTENANCE->value]);
        $driver = $this->makeDriver();

        $this->expectException(\DomainException::class);

        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);
    }

    public function test_assign_throws_if_driver_not_available(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();
        $driver->update(['status' => DriverStatus::ON_TRIP->value]);

        $this->expectException(\DomainException::class);

        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);
    }

    public function test_assign_throws_if_vehicle_capacity_too_low(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle(500); // меньше веса груза (1000)
        $driver = $this->makeDriver();

        $this->expectException(\DomainException::class);

        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);
    }

    // --- start ---

    public function test_start_moves_to_in_transit_and_updates_trip(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();
        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);

        $result = $this->stateMachine->start($request->fresh(), $this->user);

        $this->assertEquals(TransportRequestStatus::IN_TRANSIT->value, $result->status);

        $trip = Trip::where('transport_request_id', $request->id)->first();
        $this->assertEquals(TripStatus::STARTED->value, $trip->status);
        $this->assertNotNull($trip->started_at);
    }

    public function test_start_throws_for_wrong_status(): void
    {
        $request = $this->makeRequest('planned');

        $this->expectException(\DomainException::class);

        $this->stateMachine->start($request, $this->user);
    }

    // --- complete ---

    public function test_complete_moves_to_delivered_and_updates_trip(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();
        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);
        $this->stateMachine->start($request->fresh(), $this->user);

        $result = $this->stateMachine->complete($request->fresh(), [
            'actual_distance_km' => 640,
            'actual_fuel_l' => 160,
        ], $this->user);

        $this->assertEquals(TransportRequestStatus::DELIVERED->value, $result->status);

        $trip = Trip::where('transport_request_id', $request->id)->first();
        $this->assertEquals(TripStatus::COMPLETED->value, $trip->status);
        $this->assertNotNull($trip->completed_at);
        $this->assertEquals(640, $trip->actual_distance_km);
        $this->assertEquals(160, $trip->actual_fuel_l);
    }

    // --- close ---

    public function test_close_moves_to_closed(): void
    {
        $request = $this->makeRequest('delivered');

        $result = $this->stateMachine->close($request, $this->user);

        $this->assertEquals(TransportRequestStatus::CLOSED->value, $result->status);

        $this->assertDatabaseHas('request_status_history', [
            'transport_request_id' => $request->id,
            'from_status' => 'delivered',
            'to_status' => 'closed',
        ]);
    }

    public function test_close_throws_for_wrong_status(): void
    {
        $request = $this->makeRequest('in_transit');

        $this->expectException(\DomainException::class);

        $this->stateMachine->close($request, $this->user);
    }

    // --- cancel ---

    public function test_cancel_from_new(): void
    {
        $request = $this->makeRequest('new');

        $result = $this->stateMachine->cancel($request, $this->user, 'Причина отмены');

        $this->assertEquals(TransportRequestStatus::CANCELLED->value, $result->status);

        $this->assertDatabaseHas('request_status_history', [
            'transport_request_id' => $request->id,
            'from_status' => 'new',
            'to_status' => 'cancelled',
            'comment' => 'Причина отмены',
        ]);
    }

    public function test_cancel_from_assigned_releases_vehicle_driver_and_deletes_trip(): void
    {
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();
        $this->stateMachine->assign($request, $vehicle, $driver, $this->user);

        $result = $this->stateMachine->cancel($request->fresh(), $this->user);

        $this->assertEquals(TransportRequestStatus::CANCELLED->value, $result->status);
        $this->assertEquals(VehicleStatus::AVAILABLE->value, $vehicle->fresh()->status);
        $this->assertEquals(DriverStatus::AVAILABLE->value, $driver->fresh()->status);
        $this->assertDatabaseMissing('trips', ['transport_request_id' => $request->id]);
    }

    public function test_cancel_throws_for_in_transit(): void
    {
        $request = $this->makeRequest('in_transit');

        $this->expectException(\DomainException::class);

        $this->stateMachine->cancel($request, $this->user);
    }

    public function test_cancel_throws_for_delivered(): void
    {
        $request = $this->makeRequest('delivered');

        $this->expectException(\DomainException::class);

        $this->stateMachine->cancel($request, $this->user);
    }
}