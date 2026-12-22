<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Auth\Access\Response;

class AuditLogPolicy
{
	public function viewAny(User $user): bool
	{
		return $user->role === UserRole::ADMIN->value;
	}
}
