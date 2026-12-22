<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'payload' => $user->toArray(),
        ]);
    }

    public function updated(User $user): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'payload' => $user->getChanges(),
        ]);
    }

    public function deleted(User $user): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'payload' => $user->toArray(),
        ]);
    }
}
