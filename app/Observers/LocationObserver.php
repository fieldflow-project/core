<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Location;

class LocationObserver
{
    public function created(Location $location): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $location->id,
            'payload' => $location->toArray(),
        ]);
    }

    public function updated(Location $location): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $location->id,
            'payload' => $location->getChanges(),
        ]);
    }

    public function deleted(Location $location): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $location->id,
            'payload' => $location->toArray(),
        ]);
    }
}
