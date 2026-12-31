<?php

declare(strict_types=1);

namespace Src\Factory;

use Src\Models\Vehicle\Vehicle;
use Src\Models\Vehicle\DeliveryDrone;

class DeliveryDroneFactory extends VehicleFactory 
{
    public function createVehicle(string $registration): Vehicle
    {
        return new DeliveryDrone($registration, 10);
    }
}