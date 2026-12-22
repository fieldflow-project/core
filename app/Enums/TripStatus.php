<?php

declare(strict_types=1);

namespace App\Enums;

enum TripStatus: string
{
    case ASSIGNED = 'assigned';
    case STARTED = 'started';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
