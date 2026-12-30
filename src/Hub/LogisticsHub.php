<?php 

declare(strict_types=1);

namespace Src\Hub;

use Src\Models\Vehicle\Vehicle;
use Src\Models\Parcel\Parcel;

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

    public function registrerVehicle(Vehicle $vehicle): void 
    {
        $this->fleet[] = $vehicle;
    }

    public function addParcel(Parcel $parcel): void 
    {
        $this->receptionDock[] = $parcel;

    }

}