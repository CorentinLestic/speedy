<?php

declare(strict_types=1);

namespace Src\Models\Vehicle\Energy;

interface Thermal 
{
    public function refuel(): void ;
}