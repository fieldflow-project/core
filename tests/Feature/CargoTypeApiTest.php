<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CargoType;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class CargoTypeApiTest extends ApiTestCase
{
    public function test_admin_can_get_list_of_cargo_types(): void
    {
        $cargoTypeData = CargoType::factory()->create();

        $response = $this->getJson('/api/cargo-types');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', $cargoTypeData['name']);
    }

    public function test_admin_can_create_cargo_type(): void
    {
        $cargoTypeData = CargoType::factory()->raw();

        $response = $this->postJson('/api/cargo-types', $cargoTypeData);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', $cargoTypeData['name']);

        $this->assertDatabaseHas('cargo_types', ['name' => $cargoTypeData['name']]);
    }

    public function test_dispatcher_can_create_cargo_type(): void
    {
        Sanctum::actingAs(User::factory()->dispatcher()->create());

        $cargoTypeData = CargoType::factory()->raw();

        $response = $this->postJson('/api/cargo-types', $cargoTypeData);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', $cargoTypeData['name']);

        $this->assertDatabaseHas('cargo_types', ['name' => $cargoTypeData['name']]);
    }

    public function test_manager_cannot_create_cargo_type(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $cargoTypeData = CargoType::factory()->raw();

        $response = $this->postJson('/api/cargo-types', $cargoTypeData);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_cargo_type_with_invalid_data(): void
    {
        $cargoTypeData = CargoType::factory()->raw();

        $cargoTypeData['name'] = null;

        $response = $this->postJson('/api/cargo-types', $cargoTypeData);

        $response->assertStatus(422)->assertJsonValidationErrors('name');
    }

    public function test_admin_can_get_cargo_type(): void
    {
        $cargoTypeData = CargoType::factory()->create();

        $response = $this->getJson("/api/cargo-types/{$cargoTypeData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $cargoTypeData->name);

        $this->assertDatabaseHas('cargo_types', ['name' => $cargoTypeData->name]);
    }

    public function test_admin_can_update_cargo_type(): void
    {
        $cargoTypeData = CargoType::factory()->create();

        $cargoTypeData->name = "{$cargoTypeData->name} тестовый";

        $response = $this->putJson("/api/cargo-types/{$cargoTypeData->id}", $cargoTypeData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $cargoTypeData->name);

        $this->assertDatabaseHas('cargo_types', [
            'id' => $cargoTypeData->id,
            'name' => $cargoTypeData->name,
        ]);
    }

    public function test_driver_cannot_update_cargo_type(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());

        $cargoTypeData = CargoType::factory()->create();

        $cargoTypeData->name = "{$cargoTypeData->name} тестовый";

        $response = $this->putJson("/api/cargo-types/{$cargoTypeData->id}", $cargoTypeData->toArray());

        $response->assertStatus(403);
    }
}
