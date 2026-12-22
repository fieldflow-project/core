<?php

declare(strict_types=1);

namespace App\Enums;

enum VehicleType: string
{
    case TRUCK = 'truck';
    case TANKER = 'tanker';
    case TRAILER = 'trailer';
}
