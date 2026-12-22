<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Location;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class LocationApiTest extends ApiTestCase
{
    public function test_admin_can_get_list_of_locations(): void
    {
        $locationData = Location::factory()->create();

        $response = $this->getJson('/api/locations');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', $locationData->name);
    }

    public function test_admin_can_create_location(): void
    {
        $locationData = Location::factory()->raw();

        $response = $this->postJson('/api/locations', $locationData);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', $locationData['name']);

        $this->assertDatabaseHas('locations', ['name' => $locationData['name']]);
    }

    public function test_manager_cannot_create_location(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $locationData = Location::factory()->raw();

        $response = $this->postJson('/api/locations', $locationData);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_location_with_invalid_data(): void
    {
        $locationData = Location::factory()->raw();

        $locationData['name'] = null;

        $response = $this->postJson('/api/locations', $locationData);

        $response->assertStatus(422)->assertJsonValidationErrors('name');
    }

    public function test_admin_can_get_location(): void
    {
        $locationData = Location::factory()->create();

        $response = $this->getJson("/api/locations/{$locationData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $locationData->name);

        $this->assertDatabaseHas('locations', ['name' => $locationData->name]);
    }

    public function test_admin_can_update_location(): void
    {
        $locationData = Location::factory()->create();

        $locationData->name = "{$locationData->name} тестовый";

        $response = $this->putJson("/api/locations/{$locationData->id}", $locationData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $locationData->name);

        $this->assertDatabaseHas('locations', [
            'id' => $locationData->id,
            'name' => $locationData->name,
        ]);
    }

    public function test_manager_cannot_update_location(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $locationData = Location::factory()->create();

        $locationData->name = "{$locationData->name} тестовый";

        $response = $this->putJson("/api/locations/{$locationData->id}", $locationData->toArray());

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_location_with_invalid_coordinates(): void
    {
        $data = Location::factory()->raw(['latitude' => 999]);
        $response = $this->postJson('/api/locations', $data);
        $response->assertStatus(422)->assertJsonValidationErrors('latitude');
    }
}
