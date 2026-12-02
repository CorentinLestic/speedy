<?php

declare(strict_types=1);

namespace Src\Models\Enum;

enum Certification: string
{
    case B_LICENSE = 'B_LICENSE';
    case HEAVY_GOODS_LICENSE = 'HEAVY_GOODS_LICENSE';
    case DRONE_LICENSE = 'DRONE_LICENSE';
    case BULK_HANDLING = 'BULK_HANDLING';
}