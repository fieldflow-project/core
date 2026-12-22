<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Driver;

class DriverObserver
{
    public function created(Driver $driver): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $driver->id,
            'payload' => $driver->toArray(),
        ]);
    }

    public function updated(Driver $driver): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $driver->id,
            'payload' => $driver->getChanges(),
        ]);
    }

    public function deleted(Driver $driver): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $driver->id,
            'payload' => $driver->toArray(),
        ]);
    }
}
