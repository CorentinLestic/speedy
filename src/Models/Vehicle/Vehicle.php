<?php

declare(strict_types=1);

namespace Src\Models\Vehicle;

use Exception;
use Src\Models\Driver\Driver;
use Src\Models\Enum\Certification;
use Src\Models\Exception\InsufficientEnergyException;
use Src\Models\Exception\MissingCertificationException;
use Src\Models\Exception\VehicleOverloadException;
use Src\Models\Parcel\Parcel;

abstract class Vehicle
 {
    protected string $registration;
    protected float $maxLoadKg;
    protected float $energyLevel = 100;
    protected ?Driver $driver = null;
    protected array $cargo = [];


    public function __construct(string $registration, float $maxLoadKg)
    {
        $this->registration = $registration;
        $this->maxLoadKg = $maxLoadKg;
    }

     abstract protected function  getRequiredCertification(): ?Certification;

     abstract protected function calculateConsumption(float $distanceKm): float;

     public function assignDriver(Driver $driver): void 
     {
        $required = $this->getRequiredCertification();

        if($required !== null && !$driver->hasCertification($required)) {
            throw new MissingCertificationException('Vous ne possedez pas le bon permis');
        }
        $this->driver = $driver;
     }


     public function loadParcel(Parcel $parcel): void 
     {
        $total = $parcel->getTotalWeight();
        
        foreach ($this->cargo as $loadedParcel  ) {
            $total += $loadedParcel->getTotalWeight();
        } 

        if($total > $this->maxLoadKg) {
            throw new VehicleOverloadException('Le véhicule est surchargé ');
        }
        $this->cargo[] = $parcel;
     }

     public function makeTrip(float $distanceKm): void 
     {
        $consumption = $this->calculateConsumption($distanceKm);

        if($consumption > $this->energyLevel) {
            throw new InsufficientEnergyException('Energie insuffisante');
        }

        $this->energyLevel -= $consumption;
     }
     

     public function getRegistration(): string
     {
        return $this->registration;
     }

     public function getEnergyLevel(): float 
     {
        return $this->energyLevel;
     }
 }