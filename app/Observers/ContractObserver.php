<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Contract;
use App\Models\AuditLog;

class ContractObserver
{
	public function created(Contract $contract): void
	{
		AuditLog::create([
			'user_id' => auth()->id(),
			'action' => 'created',
			'entity_type' => TransportRequest::class,
			'entity_id' => $contract->id,
			'payload' => $contract->toArray(),
		]);
	}

    public function updated(Contract $contract): void
    {
		AuditLog::create([
			'user_id' => auth()->id(),
			'action' => 'updated',
			'entity_type' => TransportRequest::class,
			'entity_id' => $contract->id,
			'payload' => $contract->getChanges(),
		]);
    }

    public function deleted(Contract $contract): void
    {
		AuditLog::create([
			'user_id' => auth()->id(),
			'action' => 'deleted',
			'entity_type' => TransportRequest::class,
			'entity_id' => $contract->id,
			'payload' => $contract->toArray(),
		]);
    }
}
