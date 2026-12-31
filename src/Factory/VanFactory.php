<?php

declare(strict_types=1);

namespace Src\Factory;


use Src\Models\Vehicle\Vehicle;
use Src\Models\Vehicle\Van;

class VanFactory extends VehicleFactory 
{
    public function createVehicle(string $registration):Vehicle
    {
        return new Van($registration, 1580);

    }


}