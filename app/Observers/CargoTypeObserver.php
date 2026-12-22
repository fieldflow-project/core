<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\CargoType;

class CargoTypeObserver
{
    public function created(CargoType $cargoType): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $cargoType->id,
            'payload' => $cargoType->toArray(),
        ]);
    }

    public function updated(CargoType $cargoType): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $cargoType->id,
            'payload' => $cargoType->getChanges(),
        ]);
    }

    public function deleted(CargoType $cargoType): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $cargoType->id,
            'payload' => $cargoType->toArray(),
        ]);
    }
}
