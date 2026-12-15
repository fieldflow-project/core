<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserApiTest extends ApiTestCase
{
    public function test_get_list_users(): void
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                 ->assertJsonCount(4, 'data'); // 3 + админ из ApiTestCase
    }

    public function test_can_create_user(): void
    {
        $userData = User::factory()->raw([
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->postJson('/api/users', $userData);

        $response->assertStatus(201);
    }

    public function test_cannot_create_user_with_invalid_email(): void
    {
        $userData = User::factory()->raw([
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'email' => null,
        ]);

        $response = $this->postJson('/api/users', $userData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors('email');
    }

    public function test_can_get_user(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.email', $user->email);
    }

    public function test_can_update_user(): void
    {
        $user = User::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'email' => $user->email, // тот же email (проверка ignore)
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];

        $response = $this->putJson("/api/users/{$user->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Name');
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $response = $this->deleteJson("/api/users/{$admin->id}");

        $response->assertStatus(403);
    }

    public function test_manager_cannot_list_users(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        $response = $this->getJson('/api/users');

        $response->assertStatus(403);
    }
}