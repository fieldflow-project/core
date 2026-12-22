<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\TransportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => $this->faker->randomElement(['created', 'updated', 'deleted']),
            'entity_type' => TransportRequest::class,
            'entity_id' => $this->faker->randomNumber(),
            'payload' => ['key' => 'value'],
        ];
    }

    /**
     * Состояние: действие "created".
     */
    public function created(): static
    {
        return $this->state(fn () => ['action' => 'created']);
    }

    /**
     * Состояние: действие "updated".
     */
    public function updated(): static
    {
        return $this->state(fn () => ['action' => 'updated']);
    }

    /**
     * Состояние: действие "deleted".
     */
    public function deleted(): static
    {
        return $this->state(fn () => ['action' => 'deleted']);
    }

    /**
     * Состояние: для конкретной сущности.
     */
    public function forEntity(string $entityType, int $entityId): static
    {
        return $this->state(fn () => [
            'entity_type' => $entityType,
            'entity_id' => $entityId,
        ]);
    }
}
