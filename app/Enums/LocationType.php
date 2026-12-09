<?php

declare(strict_types=1);

namespace App\Enums;

enum LocationType: string
{
    case FIELD = 'field';
    case WAREHOUSE = 'warehouse';
    case TERMINAL = 'terminal';
}
