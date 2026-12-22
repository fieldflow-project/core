<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Contract $contract): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true);
    }

    public function update(User $user, Contract $contract): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true);
    }

    public function delete(User $user, Contract $contract): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true);
    }

    public function restore(User $user, Contract $contract): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true);
    }

    public function forceDelete(User $user, Contract $contracte): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true);
    }
}
