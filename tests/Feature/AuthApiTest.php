<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_login(): void
    {
        User::factory()->create([
            'email' => 'admin@fieldflow.local',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'admin@fieldflow.local',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email', 'role'],
            ]);
    }

    public function test_cannot_login_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@fieldflow.local',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'admin@fieldflow.local',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
    }

    public function test_cannot_login_invalid_email(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_cannot_login_inactive(): void
    {
        User::factory()->inactive()->create([
            'email' => 'blocked@fieldflow.local',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'blocked@fieldflow.local',
            'password' => 'password',
        ]);

        $response->assertStatus(403);
    }

    public function test_get_me(): void
    {
        $user = User::factory()->create(['role' => 'dispatcher']);
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_cannot_get_me_without_token(): void
    {
        $response = $this->getJson('/api/me');

        $response->assertStatus(401);
    }

    public function test_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout');

        $response->assertStatus(204);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
	
	public function test_login_is_rate_limited(): void
	{
		User::factory()->create([
			'email' => 'admin@fieldflow.local',
			'password' => Hash::make('password'),
		]);

		// 5 неудачных попыток — каждая возвращает 401
		for ($i = 0; $i < 5; $i++) {
			$this->postJson('/api/login', [
				'email' => 'admin@fieldflow.local',
				'password' => 'wrong-password',
			])->assertStatus(401);
		}

		// 6-я попытка — 429 Too Many Requests
		$this->postJson('/api/login', [
			'email' => 'admin@fieldflow.local',
			'password' => 'wrong-password',
		])->assertStatus(429);
	}
}
