<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Counterparty;

class CounterpartyObserver
{
    public function created(Counterparty $counterparty): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => TransportRequest::class,
            'entity_id' => $counterparty->id,
            'payload' => $counterparty->toArray(),
        ]);
    }

    public function updated(Counterparty $counterparty): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => TransportRequest::class,
            'entity_id' => $counterparty->id,
            'payload' => $counterparty->getChanges(),
        ]);
    }

    public function deleted(Counterparty $counterparty): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => TransportRequest::class,
            'entity_id' => $counterparty->id,
            'payload' => $counterparty->toArray(),
        ]);
    }
}
