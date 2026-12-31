<?php 

declare(strict_types=1);

namespace Src\Hub;

use Src\Models\Merchandise\RawMaterial;
use Src\Models\Vehicle\Vehicle;
use Src\Models\Parcel\Parcel;
use Src\Models\Merchandise\ManufacturedProduct;

final class LogisticsHub 
{
    private static ?self $instance = null;

    private bool $strongWindAlert = false;
    
    private array $fleet = [];

    private array $receptionDock = [];

    private function __construct(){

    }

    public static function getInstance():self {
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;

    }

    public function isStrongWindAlert(): bool {

       return $this->strongWindAlert;
    }

    public function setStrongWindAlert(bool $strongWindAlert ): void
     {

        $this->strongWindAlert = $strongWindAlert;

    }

    public function registerVehicle(Vehicle $vehicle): void 
    {
        $this->fleet[] = $vehicle;
    }

    public function receiveParcel(Parcel $parcel): void 
    {
        $this->receptionDock[] = $parcel;

    }

    public function checkReceptionDock(): void
    {
        foreach($this->receptionDock as $parcel) {
            $merchandise = $parcel->getMerchandise();

            if($merchandise instanceof ManufacturedProduct) {

                echo($merchandise->getTechnicalSheet()).PHP_EOL;
                echo($merchandise->calculateTaxeAmount()).PHP_EOL;

            }elseif($merchandise instanceof RawMaterial) {
                if($merchandise->verifyCertificateTightness()){
                    echo('Certificat valide').PHP_EOL;
                } else  {
                    echo('Certificat invalide').PHP_EOL;
                }
            }
        }
    }

}