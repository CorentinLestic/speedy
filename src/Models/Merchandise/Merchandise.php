<?php

declare(strict_types=1);

namespace Src\Models\Merchandise;

abstract class Merchandise
{
    protected string $reference;
    protected float $weightKg;
    protected float $volumeM3;
    protected float $declaredValue;

    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue)
    {
        $this->reference = $reference;
        $this->weightKg = $weightKg;
        $this->volumeM3 = $volumeM3;
        $this->declaredValue = $declaredValue;
    }

    abstract public function getTechnicalSheet(): string;

    public function getWeightKg(): float
    {   
       return $this->weightKg;
       
    }
}