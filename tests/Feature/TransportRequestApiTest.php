<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DriverStatus;
use App\Enums\TransportRequestStatus;
use App\Enums\TripStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\CargoType;
use App\Models\Counterparty;
use App\Models\Driver;
use App\Models\Location;
use App\Models\TransportRequest;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TransportRequestApiTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        Sanctum::actingAs($user);

        return $user;
    }

    private function makeRequest(string $status = 'new', ?User $creator = null): TransportRequest
    {
        $from = Location::factory()->create(['latitude' => 55.7558, 'longitude' => 37.6173]);
        $to = Location::factory()->create(['latitude' => 59.9343, 'longitude' => 30.3351]);

        return TransportRequest::factory()->create([
            'status' => $status,
            'from_location_id' => $from->id,
            'to_location_id' => $to->id,
            'cargo_weight_kg' => 1000,
            'created_by' => $creator?->id ?? User::factory()->create()->id,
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

    // --- index ---

    public function test_dispatcher_can_get_list(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        TransportRequest::factory()->count(3)->create();

        $response = $this->getJson('/api/transport-requests');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_manager_sees_only_his_requests(): void
    {
        $manager = $this->actingAsRole(UserRole::MANAGER->value);

        // 2 заявки менеджера, 1 чужая
        TransportRequest::factory()->count(2)->create(['created_by' => $manager->id]);
        TransportRequest::factory()->create(['created_by' => User::factory()->create()->id]);

        $response = $this->getJson('/api/transport-requests');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_guest_cannot_get_list(): void
    {
        $response = $this->getJson('/api/transport-requests');

        $response->assertStatus(401);
    }

    // --- store ---

    public function test_manager_can_create_request(): void
    {
        $manager = $this->actingAsRole(UserRole::MANAGER->value);

        $data = [
            'counterparty_id' => Counterparty::factory()->create()->id,
            'cargo_type_id' => CargoType::factory()->create()->id,
            'from_location_id' => Location::factory()->create()->id,
            'to_location_id' => Location::factory()->create()->id,
            'cargo_weight_kg' => 1000,
            'priority' => 'normal',
            'requested_pickup_at' => now()->addDay()->toIso8601String(),
            'requested_delivery_at' => now()->addDays(2)->toIso8601String(),
        ];

        $response = $this->postJson('/api/transport-requests', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', TransportRequestStatus::NEW->value)
            ->assertJsonPath('data.created_by', $manager->id);

        $this->assertDatabaseHas('transport_requests', [
            'created_by' => $manager->id,
            'status' => 'new',
        ]);

        $this->assertDatabaseHas('request_status_history', [
            'from_status' => null,
            'to_status' => 'new',
            'changed_by' => $manager->id,
        ]);
    }

    public function test_cannot_create_request_with_invalid_data(): void
    {
        $this->actingAsRole(UserRole::MANAGER->value);

        $response = $this->postJson('/api/transport-requests', [
            'counterparty_id' => 99999, // не существует
            'cargo_weight_kg' => -5,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['counterparty_id', 'cargo_weight_kg']);
    }

    public function test_driver_cannot_create_request(): void
    {
        $this->actingAsRole(UserRole::DRIVER->value);

        $data = [
            'counterparty_id' => Counterparty::factory()->create()->id,
            'cargo_type_id' => CargoType::factory()->create()->id,
            'from_location_id' => Location::factory()->create()->id,
            'to_location_id' => Location::factory()->create()->id,
            'cargo_weight_kg' => 1000,
            'priority' => 'normal',
            'requested_pickup_at' => now()->addDay()->toIso8601String(),
            'requested_delivery_at' => now()->addDays(2)->toIso8601String(),
        ];

        $response = $this->postJson('/api/transport-requests', $data);

        $response->assertStatus(403);
    }

    // --- show ---

    public function test_can_get_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest();

        $response = $this->getJson("/api/transport-requests/{$request->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $request->id);
    }

    public function test_manager_cannot_view_foreign_request(): void
    {
        $this->actingAsRole(UserRole::MANAGER->value);
        $foreign = TransportRequest::factory()->create([
            'created_by' => User::factory()->create()->id,
        ]);

        $response = $this->getJson("/api/transport-requests/{$foreign->id}");

        $response->assertStatus(403);
    }

    // --- update ---

    public function test_dispatcher_can_update_request_in_new(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('new');

        $response = $this->putJson("/api/transport-requests/{$request->id}", [
            'counterparty_id' => $request->counterparty_id,
            'cargo_type_id' => $request->cargo_type_id,
            'from_location_id' => $request->from_location_id,
            'to_location_id' => $request->to_location_id,
            'cargo_weight_kg' => 2000,
            'priority' => 'high',
            'requested_pickup_at' => now()->addDay()->toIso8601String(),
            'requested_delivery_at' => now()->addDays(2)->toIso8601String(),
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.cargo_weight_kg', 2000);
    }

    // --- destroy ---

    public function test_admin_can_delete_request(): void
    {
        $this->actingAsRole(UserRole::ADMIN->value);
        $request = $this->makeRequest('new');

        $response = $this->deleteJson("/api/transport-requests/{$request->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('transport_requests', ['id' => $request->id]);
    }

    public function test_manager_cannot_delete_request(): void
    {
        $this->actingAsRole(UserRole::MANAGER->value);
        $request = $this->makeRequest('new');

        $response = $this->deleteJson("/api/transport-requests/{$request->id}");

        $response->assertStatus(403);
    }

    // --- plan ---

    public function test_dispatcher_can_plan_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('new');

        $response = $this->postJson("/api/transport-requests/{$request->id}/plan");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::PLANNED->value);

        $this->assertGreaterThan(0, $response->json('data.estimated_distance_km'));
        $this->assertGreaterThan(0, $response->json('data.estimated_cost'));
    }

    public function test_manager_cannot_plan_request(): void
    {
        $this->actingAsRole(UserRole::MANAGER->value);
        $request = $this->makeRequest('new');

        $response = $this->postJson("/api/transport-requests/{$request->id}/plan");

        $response->assertStatus(403);
    }

    // --- assign ---

    public function test_dispatcher_can_assign_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $response = $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::ASSIGNED->value);

        $this->assertDatabaseHas('trips', [
            'transport_request_id' => $request->id,
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
            'status' => TripStatus::ASSIGNED->value,
        ]);

        $this->assertEquals(VehicleStatus::IN_USE->value, $vehicle->fresh()->status);
        $this->assertEquals(DriverStatus::ON_TRIP->value, $driver->fresh()->status);
    }

    public function test_assign_throws_if_vehicle_not_available(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $vehicle->update(['status' => VehicleStatus::MAINTENANCE->value]);
        $driver = $this->makeDriver();

        $response = $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        $response->assertStatus(422);
    }

    public function test_manager_cannot_assign_request(): void
    {
        $this->actingAsRole(UserRole::MANAGER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $response = $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        $response->assertStatus(403);
    }

    // --- start ---

    public function test_dispatcher_can_start_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        $response = $this->postJson("/api/transport-requests/{$request->id}/start");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::IN_TRANSIT->value);

        $trip = Trip::where('transport_request_id', $request->id)->first();
        $this->assertEquals(TripStatus::STARTED->value, $trip->status);
        $this->assertNotNull($trip->started_at);
    }

    // --- complete ---

    public function test_dispatcher_can_complete_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);
        $this->postJson("/api/transport-requests/{$request->id}/start");

        $response = $this->postJson("/api/transport-requests/{$request->id}/complete", [
            'actual_distance_km' => 640,
            'actual_fuel_l' => 160,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::DELIVERED->value);

        $trip = Trip::where('transport_request_id', $request->id)->first();
        $this->assertEquals(TripStatus::COMPLETED->value, $trip->status);
        $this->assertEquals(640, $trip->actual_distance_km);
        $this->assertEquals(160, $trip->actual_fuel_l);
    }

    // --- close ---

    public function test_dispatcher_can_close_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('delivered');

        $response = $this->postJson("/api/transport-requests/{$request->id}/close");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::CLOSED->value);
    }

    // --- cancel ---

    public function test_manager_can_cancel_new_request(): void
    {
        $manager = $this->actingAsRole(UserRole::MANAGER->value);
        $request = $this->makeRequest('new', $manager);

        $response = $this->postJson("/api/transport-requests/{$request->id}/cancel", [
            'comment' => 'Отмена по просьбе клиента',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::CANCELLED->value);

        $this->assertDatabaseHas('request_status_history', [
            'transport_request_id' => $request->id,
            'to_status' => 'cancelled',
            'comment' => 'Отмена по просьбе клиента',
        ]);
    }

    public function test_dispatcher_can_cancel_assigned_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        $response = $this->postJson("/api/transport-requests/{$request->id}/cancel");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', TransportRequestStatus::CANCELLED->value);

        $this->assertEquals(VehicleStatus::AVAILABLE->value, $vehicle->fresh()->status);
        $this->assertEquals(DriverStatus::AVAILABLE->value, $driver->fresh()->status);
        $this->assertDatabaseMissing('trips', ['transport_request_id' => $request->id]);
    }

    public function test_cannot_cancel_in_transit_request(): void
    {
        $this->actingAsRole(UserRole::DISPATCHER->value);
        $request = $this->makeRequest('planned');
        $vehicle = $this->makeVehicle();
        $driver = $this->makeDriver();

        $this->postJson("/api/transport-requests/{$request->id}/assign", [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);
        $this->postJson("/api/transport-requests/{$request->id}/start");

        $response = $this->postJson("/api/transport-requests/{$request->id}/cancel");

        $response->assertStatus(422);
    }
}
