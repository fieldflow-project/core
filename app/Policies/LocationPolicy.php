<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Location;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Enums\UserRole;

class LocationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Location $location): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value,], true);
    }

    public function update(User $user, Location $location): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value,], true);
    }

    public function delete(User $user, Location $location): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value,], true);
    }

    public function restore(User $user, Location $location): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value,], true);
    }

    public function forceDelete(User $user, Location $location): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value,], true);
    }
}
