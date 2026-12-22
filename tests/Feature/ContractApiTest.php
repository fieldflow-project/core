<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class ContractApiTest extends ApiTestCase
{
    public function test_admin_can_get_list_of_contracts(): void
    {
        Contract::factory()->count(5)->create();

        $response = $this->getJson('/api/contracts');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_admin_can_create_contract(): void
    {
        $contractData = Contract::factory()->raw();

        $response = $this->postJson('/api/contracts', $contractData);

        $response->assertStatus(201)
            ->assertJsonPath('data.number', $contractData['number']);

        $this->assertDatabaseHas('contracts', ['number' => $contractData['number']]);
    }

    public function test_manager_can_create_contract(): void
    {
        Sanctum::actingAs(User::factory()->manager()->create());

        $contractData = Contract::factory()->raw();

        $response = $this->postJson('/api/contracts', $contractData);

        $response->assertStatus(201)
            ->assertJsonPath('data.number', $contractData['number']);

        $this->assertDatabaseHas('contracts', ['number' => $contractData['number']]);
    }

    public function test_dispatcher_can_create_contract(): void
    {
        Sanctum::actingAs(User::factory()->dispatcher()->create());

        $contractData = Contract::factory()->raw();

        $response = $this->postJson('/api/contracts', $contractData);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_create_contract_with_invalid_data(): void
    {
        $contractData = Contract::factory()->raw();

        $contractData['number'] = null;

        $response = $this->postJson('/api/contracts', $contractData);

        $response->assertStatus(422)->assertJsonValidationErrors('number');
    }

    public function test_admin_can_get_contract(): void
    {
        $contractData = Contract::factory()->create();

        $response = $this->getJson("/api/contracts/{$contractData->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.number', $contractData->number);

        $this->assertDatabaseHas('contracts', ['number' => $contractData->number]);
    }

    public function test_admin_can_update_contract(): void
    {
        $contractData = Contract::factory()->create();

        $contractData->number = "{$contractData->number} тестовый";

        $response = $this->putJson("/api/contracts/{$contractData->id}", $contractData->toArray());

        $response->assertStatus(200)
            ->assertJsonPath('data.number', $contractData->number);

        $this->assertDatabaseHas('contracts', [
            'id' => $contractData->id,
            'number' => $contractData->number,
        ]);
    }

    public function test_driver_cannot_update_contract(): void
    {
        Sanctum::actingAs(User::factory()->driver()->create());

        $contractData = Contract::factory()->create();

        $contractData->number = "{$contractData->number} тестовый";

        $response = $this->putJson("/api/contracts/{$contractData->id}", $contractData->toArray());

        $response->assertStatus(403);
    }
}
