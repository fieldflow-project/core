<?php

declare(strict_types=1);

namespace App\Enums;

enum DriverStatus: string
{
    case AVAILABLE = 'available';
    case ON_TRIP = 'on_trip';
    case VACATION = 'vacation';
}
