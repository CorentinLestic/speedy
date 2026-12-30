<?php

declare(strict_types=1);

namespace Src\Models\Vehicle;

use Src\Models\Enum\Certification;
use Src\Models\Parcel\Parcel;
use Src\Hub\LogisticsHub;
use Src\Models\Exception\LogisticsException;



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


    public function loadParcel(Parcel $parcel): void
    {
        $instance = LogisticsHub::getInstance();

        if ($parcel->IsFragile() && $instance->isStrongWindAlert()) {
            throw new LogisticsException('Colis fragile le drone ne peux pas le charger');
        }

        parent::loadParcel($parcel);

    }



}