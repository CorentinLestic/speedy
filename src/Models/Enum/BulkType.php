<?php 

declare(strict_types=1);

namespace src\Models\Enum;

enum BulkType: string
{
    case LIQUID = 'LIQUID';
    case SOLID = 'SOLID';
    case GAS = 'GAS';
}

