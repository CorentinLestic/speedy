<?php

declare(strict_types=1);

namespace Src\Factory;

use Src\Models\Vehicle\Vehicle;
use Src\Models\Vehicle\CargoBike;

class CargoBikeFactory extends VehicleFactory
{
    public function createVehicle(string $registration): Vehicle
    {
        return new CargoBike($registration, 150);
    }
}