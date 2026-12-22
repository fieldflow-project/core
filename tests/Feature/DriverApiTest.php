<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class DriverApiTest extends ApiTestCase
{
    public function test_admin_can_get_list_of_drivers(): void
    {
        $driverData = Driver::factory()->create();

        $response = $this->getJson('/api/drivers');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.fullName', $driverData->full_name);
    }

    public function test_admin_can_create_driver(): void
    {
        $driverData = Driver::factory()->raw();

        $response = $this->postJson('/api/drivers', $driverData);

        $response->assertStatus(201)
            ->assertJsonPath('data.fullName', $driverData['full_name']);

        $this->assertDatabaseHas('drivers', ['full_name' => $driverData['full_name']]);
    }

    public function test_manager_cannot_create_driver(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $driverData = Driver::factory()->raw();

        $response = $this->postJson('/api/drivers', $driverData);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_driver_with_invalid_data(): void
    {
        $driverData = Driver::factory()->raw();

        $driverData['full_name'] = null;

        $response = $this->postJson('/api/drivers', $driverData);

        $response->assertStatus(422)->assertJsonValidationErrors('full_name');
    }

    public function test_admin_can_get_driver(): void
    {
        $driverData = Driver::factory()->create();

        $response = $this->getJson("/api/drivers/{$driverData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.fullName', $driverData['full_name']);

        $this->assertDatabaseHas('drivers', ['full_name' => $driverData['full_name']]);
    }

    public function test_admin_can_update_driver(): void
    {
        $driverData = Driver::factory()->create();

        $driverData->full_name = "{$driverData->full_name} тестовый";

        $response = $this->putJson("/api/drivers/{$driverData->id}", $driverData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.fullName', $driverData->full_name);

        $this->assertDatabaseHas('drivers', [
            'id' => $driverData->id,
            'full_name' => $driverData->full_name,
        ]);
    }

    public function test_manager_cannot_update_driver(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $driverData = Driver::factory()->create();

        $driverData->full_name = "{$driverData->full_name} тестовый";

        $response = $this->putJson("/api/drivers/{$driverData->id}", $driverData->toArray());

        $response->assertStatus(403);
    }
}
