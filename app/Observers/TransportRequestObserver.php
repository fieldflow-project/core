<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\TransportRequest;

class TransportRequestObserver
{
    public function created(TransportRequest $transportRequest): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $transportRequest->id,
            'payload' => $transportRequest->toArray(),
        ]);
    }

    public function updated(TransportRequest $transportRequest): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $transportRequest->id,
            'payload' => $transportRequest->getChanges(),
        ]);
    }

    public function deleted(TransportRequest $transportRequest): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $transportRequest->id,
            'payload' => $transportRequest->toArray(),
        ]);
    }
}
