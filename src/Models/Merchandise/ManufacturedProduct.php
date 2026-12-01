<?php 

declare(strict_types=1);

namespace Src\Models\Merchandise;

class ManufacturedProduct extends Merchandise 
{
    private string $barCode;
    private bool $requiresCustomsDuties;
    private float $vatRate;

    public function __construct(string $barCode, bool $requiresCustomsDuties, float $vatRate, string $reference, float $weightKg, float $volumeM3, float $declaredValue)
    {
        parent::__construct($reference, $weightKg, $volumeM3, $declaredValue);
        $this->$barCode = $barCode;
        $this->requiresCustomsDuties = $requiresCustomsDuties;
        $this->vatRate = $vatRate;
    }

    public function getTechnicalSheet(): string
    {
        return "Product {$this->reference} - barcode {$this->barCode} - {$this->weightKg} kg -{$this->volumeM3} m3";
    }

    public function calculateTaxeAmount(): float
    {
        $vat = $this->declaredValue * $this->vatRate / 100;
        $customs = 0.0;

        if($this->requiresCustomsDuties) {
            $customs = $this->declaredValue * 0.20;
        }

        return $vat + $customs;
    }

    public function getBarcode(): string
    {
        return $this->barCode;
    }

}