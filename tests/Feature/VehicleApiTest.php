<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Laravel\Sanctum\Sanctum;

class VehicleApiTest extends ApiTestCase
{
    public function test_admin_can_get_list_of_vehicles(): void
    {
        $vehicleData = Vehicle::factory()->create();

        $response = $this->getJson('/api/vehicles');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.plateNumber', $vehicleData->plate_number);
    }

    public function test_admin_can_create_vehicle(): void
    {
        $vehicleData = Vehicle::factory()->raw();

        $response = $this->postJson('/api/vehicles', $vehicleData);

        $response->assertStatus(201)
            ->assertJsonPath('data.plateNumber', $vehicleData['plate_number']);

        $this->assertDatabaseHas('vehicles', ['plate_number' => $vehicleData['plate_number']]);
    }

    public function test_dispatcher_can_create_vehicle(): void
    {
        Sanctum::actingAs(User::factory()->dispatcher()->create());

        $response = $this->postJson('/api/vehicles', Vehicle::factory()->raw());

        $response->assertStatus(201);
    }

    public function test_driver_cannot_create_vehicle(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());

        $response = $this->postJson('/api/vehicles', Vehicle::factory()->raw());

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_vehicle_with_invalid_data(): void
    {
        $vehicleData = Vehicle::factory()->raw();

        $vehicleData['plate_number'] = null;

        $response = $this->postJson('/api/vehicles', $vehicleData);

        $response->assertStatus(422)->assertJsonValidationErrors('plate_number');
    }

    public function test_admin_can_get_vehicle(): void
    {
        $vehicleData = Vehicle::factory()->create();

        $response = $this->getJson("/api/vehicles/{$vehicleData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.plateNumber', $vehicleData->plate_number);

        $this->assertDatabaseHas('vehicles', ['plate_number' => $vehicleData->plate_number]);
    }

    public function test_admin_can_update_vehicle(): void
    {
        $vehicleData = Vehicle::factory()->create();

        $vehicleData->plate_number = "{$vehicleData->plate_number} тестовый";

        $response = $this->putJson("/api/vehicles/{$vehicleData->id}", $vehicleData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.plateNumber', $vehicleData->plate_number);

        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicleData->id,
            'plate_number' => $vehicleData->plate_number,
        ]);
    }

    public function test_manager_cannot_update_vehicle(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $vehicleData = Vehicle::factory()->create();

        $vehicleData->plate_number = "{$vehicleData->plate_number} тестовый";

        $response = $this->putJson("/api/vehicles/{$vehicleData->id}", $vehicleData->toArray());

        $response->assertStatus(403);
    }
}
