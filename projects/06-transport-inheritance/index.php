<?php

class Transport {
    protected $model;
    protected $speed;

    public function __construct($model) {
        $this->model = $model;
    }

    public function getModel() {
        return $this->model;
    }

    public function setSpeed($speed) {
        $this->speed = $speed;
    }

    public function getSpeed() {
        return $this->speed;
    }
}

class Auto extends Transport {
    private $FuelType;

    public function __construct($model, $FuelType) {
        parent::__construct($model);
        $this->FuelType = $FuelType;
    }

    public function getFuelType() {
        return $this->FuelType;
    }
}

class Airplane extends Transport {
    private $wingspan;

    public function setWingspan($wingspan) {
        $this->wingspan = $wingspan;
    }

    public function getWingspan() {
        return $this->wingspan;
    }
}

$auto = new Auto("Citroen C5", "Diesel");
$auto->setSpeed(120);

echo $auto->getModel() . "<br>";
echo $auto->getSpeed() . "<br>";
echo $auto->getFuelType() . "<br>";

$plane = new Airplane("Boeing 737");
$plane->setSpeed(850);
$plane->setWingspan(35.8);

echo $plane->getModel() . "<br>";
echo $plane->getSpeed() . "<br>";
echo $plane->getWingspan() . "<br>";

?>
