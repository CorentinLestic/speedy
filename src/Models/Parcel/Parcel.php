<?php 

declare(strict_types=1);

namespace Src\Models\Parcel;

use Src\Models\Enum\ParcelStatus;
use Src\Models\Merchandise\Merchandise;

class Parcel 
{
    private string $parcelId;
    private Merchandise $merchandise;
    private bool $isFragile;
    private ParcelStatus $status;

    public function __construct(string $parcelId, Merchandise $merchandise, bool $isFragile)
    {
        $this->parcelId = $parcelId;
        $this->merchandise = $merchandise;
        $this->isFragile = $isFragile;
        $this->status = ParcelStatus::PENDING;
    }

    public function getTotalWeight(): float 
    {
        return $this->merchandise->getWeightKg();
    }

    public function getMerchandise(): Merchandise
    {
        return $this->merchandise;
    }

    public function markAsDelivered(): void 
    {
        $this->status = ParcelStatus::DELIVERED;
    }

    public function getParcelId(): string 
    {
        return $this->parcelId;
    }

    public function IsFragile(): bool
    {
        return $this->isFragile;
    }

    public function getStatus(): ParcelStatus
    {
        return $this->status;
    }


}