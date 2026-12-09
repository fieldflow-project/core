<?php

declare(strict_types=1);

namespace App\Enums;

enum RequestStatus: string
{
    case NEW = 'new';
    case PLANNED = 'planned';
    case ASSIGNED = 'assigned';
    case IN_TRANSIT = 'in_transit';
    case DELIVERED = 'delivered';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
}
