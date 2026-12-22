<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case DISPATCHER = 'dispatcher';
    case MANAGER = 'manager';
    case DRIVER = 'driver';
}
