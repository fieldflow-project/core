<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\Feature\ApiTestCase;
use App\Models\Vehicle;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class VehicleApiTest extends ApiTestCase
{
	public function test_can_get_list_of_vehicles(): void
	{
		$vehicleData = Vehicle::factory()->create();

		$response = $this->getJson('/api/vehicles');

		$response->assertStatus(200)
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.plateNumber', $vehicleData->plate_number);
	}
	
	public function test_can_create_vehicle(): void
	{
		$vehicleData = Vehicle::factory()->raw();
		
		$response = $this->postJson('/api/vehicles', $vehicleData);

		$response->assertStatus(201)
				 ->assertJsonPath('data.plateNumber', $vehicleData['plate_number']);
				 
		$this->assertDatabaseHas('vehicles', ['plate_number' => $vehicleData['plate_number']]);
	}

	public function test_cannot_create_vehicle_with_invalid_data(): void
	{
		$vehicleData = Vehicle::factory()->raw();
		
		$vehicleData['plate_number'] = null;

		$response = $this->postJson('/api/vehicles', $vehicleData);

		$response->assertStatus(422)->assertJsonValidationErrors('plate_number');
	}
	
	public function test_can_get_vehicle(): void
	{
        $vehicleData = Vehicle::factory()->create();

		$response = $this->getJson("/api/vehicles/{$vehicleData->id}");

		$response->assertStatus(200)
				 ->assertJsonPath('data.plateNumber', $vehicleData->plate_number);
				 
		$this->assertDatabaseHas('vehicles', ['plate_number' => $vehicleData->plate_number]);
	}
	
	public function test_can_update_vehicle(): void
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
}
