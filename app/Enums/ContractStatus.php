<?php

declare(strict_types=1);

namespace App\Enums;

enum ContractStatus: string
{
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case CLOSED = 'closed';
}
