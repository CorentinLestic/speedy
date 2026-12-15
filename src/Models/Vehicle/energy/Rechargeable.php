<?php

declare(strict_types=1);

namespace Src\Models\Vehicle\Energy;

interface Rechargeable
{
    public function reloadBattery(): void;

}