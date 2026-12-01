<?php 

declare(strict_types=1);

namespace Src\Models\Merchandise;

use src\Models\Enum\BulkType;

class RawMaterial extends Merchandise 
{
    private BulkType $bulkType;
    private string $conformityCertificate;

    public function __construct(string $reference, float $weightKg, float $volumeM3, float $declaredValue,  BulkType $bulkType, string $conformityCertificate)
    {
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
        $this->bulkType = $bulkType;
        $this->conformityCertificate = $conformityCertificate;
    }

    public function getTechnicalSheet(): string
    {
        return "Raw material {$this->reference} ({$this->bulkType->value}) - {$this->weightKg} kg - {$this->volumeM3} m3";
    }
    
    public function verifyCertificateTightness(): bool
    {
        return $this->conformityCertificate !== '';
    }

    public function getBulkType(): BulkType
    {
        return $this->bulkType;
    }
}
