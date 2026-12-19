<?php

abstract class Vehicle {
    protected $year;

    public function __construct($year) {
        $this->year = $year;
    }

    abstract public function getFee();
}

class Car extends Vehicle {
    private $type;

    public function __construct($year, $type) {
        parent::__construct($year);
        $this->type = $type;
    }

    public function getFee() {
        if ($this->type == "kombi") {
            return $this->year * 3;
        } else {
            return $this->year * 2;
        }
    }
}

class Bus extends Vehicle {
    private $passengers;

    public function __construct($year, $passengers) {
        parent::__construct($year);
        $this->passengers = $passengers;
    }

    public function getFee() {
        return $this->year * $this->passengers;
    }
}

class Parking {
    private $capacity;
    private $vehicles = array();

    public function __construct($capacity) {
        $this->capacity = $capacity;
    }

    public function addVehicle(Vehicle $vehicle) {
        if (count($this->vehicles) < $this->capacity) {
            $this->vehicles[] = $vehicle;
        } else {
            echo "Parking is full!";
        }
    }

    public function removeVehicle() {
        array_pop($this->vehicles);
    }

    public function totalFee() {
        $sum = 0;

        foreach ($this->vehicles as $vehicle) {
            $sum += $vehicle->getFee();
        }

        return $sum;
    }
}

$car1 = new Car(2020, "sedan");
$car2 = new Car(2018, "kombi");
$bus1 = new Bus(2015, 40);

$parking = new Parking(5);

$parking->addVehicle($car1);
$parking->addVehicle($car2);
$parking->addVehicle($bus1);

echo $parking->totalFee();

$parking->removeVehicle();

echo "<br>";
echo $parking->totalFee();

?>
