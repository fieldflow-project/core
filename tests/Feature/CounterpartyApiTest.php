<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Counterparty;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class CounterpartyApiTest extends ApiTestCase
{
    public function test_can_get_list_of_counterparties(): void
    {
        Counterparty::factory()->count(5)->create();

        $response = $this->getJson('/api/counterparties');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_admin_can_create_counterparty(): void
    {
        $counterpartyData = Counterparty::factory()->raw();

        $response = $this->postJson('/api/counterparties', $counterpartyData);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', $counterpartyData['name']);

        $this->assertDatabaseHas('counterparties', ['inn' => $counterpartyData['inn']]);
    }

    public function test_manager_can_create_counterparty(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $counterpartyData = Counterparty::factory()->raw();

        $response = $this->postJson('/api/counterparties', $counterpartyData);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', $counterpartyData['name']);

        $this->assertDatabaseHas('counterparties', ['inn' => $counterpartyData['inn']]);
    }

    public function test_driver_cannot_create_counterparty(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());

        $counterpartyData = Counterparty::factory()->raw();

        $response = $this->postJson('/api/counterparties', $counterpartyData);

        $response->assertStatus(403);
    }

    public function test_can_get_counterparty(): void
    {
        $counterpartyData = Counterparty::factory()->create();

        $response = $this->getJson("/api/counterparties/{$counterpartyData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $counterpartyData->name);

        $this->assertDatabaseHas('counterparties', ['inn' => $counterpartyData->inn]);
    }

    public function test_admin_cannot_create_counterparty_with_invalid_data(): void
    {
        $counterpartyData = Counterparty::factory()->raw();

        $counterpartyData['name'] = null;

        $response = $this->postJson('/api/counterparties', $counterpartyData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_admin_can_update_counterparty(): void
    {
        $counterpartyData = Counterparty::factory()->create();

        $counterpartyData->name = "{$counterpartyData->name} тестовый";

        $response = $this->putJson("/api/counterparties/{$counterpartyData->id}", $counterpartyData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.name', $counterpartyData->name);

        $this->assertDatabaseHas('counterparties', [
            'id' => $counterpartyData->id,
            'name' => $counterpartyData->name,
        ]);
    }

    public function test_admin_cannot_create_counterparty_with_duplicate_inn(): void
    {
        $counterpartyData = Counterparty::factory()->create();

        $counterpartyData->name = "{$counterpartyData->name} дублированный";

        $response = $this->postJson('/api/counterparties', $counterpartyData->toArray());

        $response->assertStatus(422)
            ->assertJsonValidationErrors('inn');
    }

    public function test_dispatcher_cannot_create_counterparty(): void
    {
        Sanctum::actingAs(User::factory()->dispatcher()->create());

        $counterpartyData = Counterparty::factory()->create();

        $counterpartyData->name = "{$counterpartyData->name} тестовый";

        $response = $this->putJson("/api/counterparties/{$counterpartyData->id}", $counterpartyData->toArray());

        $response->assertStatus(403);
    }
}
