<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TripStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\TransportRequest;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Laravel\Sanctum\Sanctum;

class DashboardApiTest extends ApiTestCase
{
    // --- summary ---

    public function test_admin_can_get_summary(): void
    {
        TransportRequest::factory()->count(2)->create(['status' => 'new']);
        TransportRequest::factory()->count(3)->create(['status' => 'planned']);

        $response = $this->getJson('/api/dashboard/summary');

        $response->assertStatus(200)
                 ->assertJsonPath('data.requests_by_status.new', 2)
                 ->assertJsonPath('data.requests_by_status.planned', 3)
                 ->assertJsonPath('data.total_requests', 5);
    }

    public function test_dispatcher_can_get_summary(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::DISPATCHER->value]));

        $response = $this->getJson('/api/dashboard/summary');

        $response->assertStatus(200);
    }

    public function test_manager_cannot_get_summary(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::MANAGER->value]));

        $response = $this->getJson('/api/dashboard/summary');

        $response->assertStatus(403);
    }

    public function test_driver_cannot_get_summary(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::DRIVER->value]));

        $response = $this->getJson('/api/dashboard/summary');

        $response->assertStatus(403);
    }

    public function test_guest_cannot_get_summary(): void
    {
        $this->app['auth']->forgetGuards();

        $response = $this->getJson('/api/dashboard/summary');

        $response->assertStatus(401);
    }

    // --- overdue ---

    public function test_overdue_returns_only_overdue_requests(): void
    {
        // просроченная (в статусе new, delivery_at в прошлом)
        TransportRequest::factory()->create([
            'status' => 'new',
            'requested_delivery_at' => now()->subDay(),
        ]);

        // не просроченная (delivery_at в будущем)
        TransportRequest::factory()->create([
            'status' => 'new',
            'requested_delivery_at' => now()->addDay(),
        ]);

        // просроченная, но уже delivered — не должна попасть
        TransportRequest::factory()->create([
            'status' => 'delivered',
            'requested_delivery_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/dashboard/overdue');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }

    // --- vehicle-load ---

    public function test_vehicle_load_returns_vehicles_with_active_trips_count(): void
    {
        $vehicle = Vehicle::factory()->create([
            'status' => VehicleStatus::IN_USE->value,
        ]);

        Trip::factory()->create([
            'vehicle_id' => $vehicle->id,
            'status' => TripStatus::ASSIGNED->value,
        ]);

        $response = $this->getJson('/api/dashboard/vehicle-load');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.id', $vehicle->id)
                 ->assertJsonPath('data.0.active_trips_count', 1);
    }
}