<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\CargoType;
use App\Models\User;

class CargoTypePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CargoType $cargoType): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function update(User $user, CargoType $cargoType): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function delete(User $user, CargoType $cargoType): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function restore(User $user, CargoType $cargoType): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function forceDelete(User $user, CargoType $cargoType): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }
}
