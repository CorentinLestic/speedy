<?php

declare(strict_types=1);

namespace Src\Models\Vehicle;

use Src\Models\Enum\Certification;



class Van extends Vehicle implements Thermal {

public function getRequiredCertification(): ?Certification 
{
    return Certification::B_LICENSE;
}


public function calculateConsumption(float $distanceKm): float
{
    return $distanceKm * 1.5;
}

public function refuel(): void
{
    $this->energyLevel = 100;
}

}
