<?php 

declare(strict_types=1);

namespace Src\Factory;

use Src\Models\Vehicle\Vehicle;
use Src\Hub\LogisticsHub;

abstract class VehicleFactory 
{
    abstract public function createVehicle(string $registration):Vehicle;


    public function commissionVehicle(string $registration): Vehicle
    {
        $vehicle = $this->createVehicle($registration);

        $instance = LogisticsHub::getInstance();
        $instance->registerVehicle($vehicle);
        return $vehicle;
    }
}