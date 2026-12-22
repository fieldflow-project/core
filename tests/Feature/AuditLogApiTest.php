<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\TransportRequest;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use App\Models\Counterparty;
use App\Models\CargoType;
use App\Models\Location;

class AuditLogApiTest extends ApiTestCase
{
    // setUp() уже есть в ApiTestCase: админ залогинен

    // --- Доступ ---

    public function test_admin_can_get_audit_log(): void
    {
        // админ уже залогинен в ApiTestCase
        AuditLog::factory()->count(3)->create();

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }

    public function test_manager_cannot_get_audit_log(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::MANAGER->value]));

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(403);
    }

    public function test_dispatcher_cannot_get_audit_log(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::DISPATCHER->value]));

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(403);
    }

    public function test_driver_cannot_get_audit_log(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::DRIVER->value]));

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(403);
    }

    public function test_guest_cannot_get_audit_log(): void
    {
        // «Разлогиниваем» — но в ApiTestCase админ уже залогинен.
        // Чтобы проверить 401, нужно сделать запрос без Sanctum::actingAs.
        // Проще — использовать отдельный тест-класс без ApiTestCase,
        // либо temporarily «сбросить» пользователя.
        $this->app['auth']->forgetGuards();

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(401);
    }

    // --- Структура ответа ---

    public function test_audit_log_resource_structure(): void
    {
        $user = User::factory()->create(['name' => 'Иван']);
        AuditLog::factory()->create([
            'user_id' => $user->id,
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => 42,
            'payload' => ['status' => 'new'],
        ]);

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.action', 'created')
                 ->assertJsonPath('data.0.entity_type', TransportRequest::class)
                 ->assertJsonPath('data.0.entity_id', 42)
                 ->assertJsonPath('data.0.user_id', $user->id);
    }

    // --- Сортировка ---

    public function test_audit_log_ordered_by_created_at_desc(): void
    {
        $old = AuditLog::factory()->create(['created_at' => now()->subDay()]);
        $new = AuditLog::factory()->create(['created_at' => now()]);

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.id', $new->id)
                 ->assertJsonPath('data.1.id', $old->id);
    }

    // --- Пагинация ---

    public function test_audit_log_paginated(): void
    {
        AuditLog::factory()->count(20)->create();

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(200)
                 ->assertJsonCount(15, 'data')
                 ->assertJsonStructure([
                     'data',
                     'links',
                     'meta' => ['current_page', 'total', 'per_page', 'last_page'],
                 ]);
    }

    // --- Интеграция с Observer ---

    public function test_audit_log_recorded_on_transport_request_create(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => UserRole::MANAGER->value]));

        $data = [
            'counterparty_id' => Counterparty::factory()->create()->id,
            'cargo_type_id' => CargoType::factory()->create()->id,
            'from_location_id' => Location::factory()->create()->id,
            'to_location_id' => Location::factory()->create()->id,
            'cargo_weight_kg' => 1000,
            'priority' => 'normal',
            'requested_pickup_at' => now()->addDay()->toIso8601String(),
            'requested_delivery_at' => now()->addDays(2)->toIso8601String(),
        ];

        $response = $this->postJson('/api/transport-requests', $data);
        $response->assertStatus(201);

        $this->assertDatabaseHas('audit_log', [
            'action' => 'created',
            'entity_type' => TransportRequest::class,
        ]);
    }

    public function test_audit_log_recorded_on_status_change(): void
    {
        $dispatcher = User::factory()->create(['role' => UserRole::DISPATCHER->value]);
        Sanctum::actingAs($dispatcher);

        $request = TransportRequest::factory()->create(['status' => 'new']);

        $response = $this->postJson("/api/transport-requests/{$request->id}/plan");
        $response->assertStatus(200);

        $this->assertDatabaseHas('audit_log', [
            'user_id' => $dispatcher->id,
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $request->id,
        ]);
    }
}