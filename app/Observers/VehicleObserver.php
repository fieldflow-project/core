<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Vehicle;

class VehicleObserver
{
    public function created(Vehicle $vehicle): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $vehicle->id,
            'payload' => $vehicle->toArray(),
        ]);
    }

    public function updated(Vehicle $vehicle): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $vehicle->id,
            'payload' => $vehicle->getChanges(),
        ]);
    }

    public function deleted(Vehicle $vehicle): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $vehicle->id,
            'payload' => $vehicle->toArray(),
        ]);
    }
}
