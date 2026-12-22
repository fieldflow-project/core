<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\TransportRequest;
use App\Models\User;

class TransportRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, TransportRequest $transportRequest): bool
    {
        if ($user->role === UserRole::ADMIN->value || $user->role === UserRole::DISPATCHER->value) {
            return true;
        }
        if ($user->role === UserRole::MANAGER->value) {
            return $transportRequest->created_by === $user->id;
        }
        if ($user->role === UserRole::DRIVER->value) {
            return $transportRequest->trip?->driver_id === $user->driver?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [
            UserRole::ADMIN->value,
            UserRole::DISPATCHER->value,
            UserRole::MANAGER->value,
        ], true);
    }

    public function update(User $user, TransportRequest $transportRequest): bool
    {
        if (! in_array($transportRequest->status, ['new', 'planned'], true)) {
            return false;
        }

        return in_array($user->role, [
            UserRole::ADMIN->value,
            UserRole::DISPATCHER->value,
            UserRole::MANAGER->value,
        ], true);
    }

    public function delete(User $user, TransportRequest $transportRequest): bool
    {
        return $user->role === UserRole::ADMIN->value;
    }

    public function plan(User $user, TransportRequest $transportRequest): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function assign(User $user, TransportRequest $transportRequest): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function start(User $user, TransportRequest $transportRequest): bool
    {
        if (in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true)) {
            return true;
        }
        if ($user->role === UserRole::DRIVER->value) {
            return $transportRequest->trip?->driver_id === $user->driver?->id;
        }

        return false;
    }

    public function complete(User $user, TransportRequest $transportRequest): bool
    {
        return $this->start($user, $transportRequest);
    }

    public function close(User $user, TransportRequest $transportRequest): bool
    {
        return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
    }

    public function cancel(User $user, TransportRequest $transportRequest): bool
    {
        if ($transportRequest->status === 'assigned') {
            return in_array($user->role, [UserRole::ADMIN->value, UserRole::DISPATCHER->value], true);
        }

        return in_array($user->role, [
            UserRole::ADMIN->value,
            UserRole::DISPATCHER->value,
            UserRole::MANAGER->value,
        ], true);
    }
}
