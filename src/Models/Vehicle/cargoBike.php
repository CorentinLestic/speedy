<?php

declare(strict_types=1);

namespace Src\Models\Vehicle;

use Src\Models\Enum\Certification;

class CargoBike extends Vehicle implements Rechargeable {


public function getRequiredCertification(): ?Certification 
{
    return null;
}


public function calculateConsumption(float $distanceKm): float
{
    return $distanceKm * 0.5;
}


public function reloadBattery(): void
{
    $this->energyLevel = 100;
}


}