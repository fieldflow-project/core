<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Counterparty;
use App\Models\User;
use App\Enums\UserRole;

class CounterpartyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Counterparty $counterparty): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value,], true);
    }

    public function update(User $user, Counterparty $counterparty): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value,], true);
    }

    public function delete(User $user, Counterparty $counterparty): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value,], true);
    }

    public function restore(User $user, Counterparty $counterparty): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value,], true);
    }

    public function forceDelete(User $user, Counterparty $counterpartye): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value,], true);
    }

}
