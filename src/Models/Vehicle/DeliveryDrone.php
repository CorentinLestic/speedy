<?php 

declare(strict_types=1);

namespace Src\Models\Vehicle;

use Src\Models\Enum\Certification;


class DeliveryDrone extends Vehicle implements Rechargeable 
{
    public function getRequiredCertification(): ?Certification 
{
    return Certification::DRONE_LICENSE;
}


public function calculateConsumption(float $distanceKm): float
{
    return $distanceKm * 1;
}


public function reloadBattery(): void
{
    $this->energyLevel = 100;
}

}