<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Trip;

class TripObserver
{
    public function created(Trip $trip): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $trip->id,
            'payload' => $trip->toArray(),
        ]);
    }

    public function updated(Trip $trip): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $trip->id,
            'payload' => $trip->getChanges(),
        ]);
    }

    public function deleted(Trip $trip): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $trip->id,
            'payload' => $trip->toArray(),
        ]);
    }
}
