<?php 

declare(strict_types=1);

namespace Src\Models\Enum;

enum ParcelStatus: string 
{
    case PENDING = 'PENDING';
    case IN_TRANSIT = 'IN_TRANSIT';
    case DELIVERED = 'DELIVERED';
}