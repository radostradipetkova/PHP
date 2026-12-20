<?php
class Appliance {
    protected $model;
    protected $power;
    public function __construct($model) {
        $this->model = $model;
    }
    public function getModel() {
        return $this->model;
    }
    public function setPower($power) {
        $this->power = $power;
    }
    public function getPower() {
        return $this->power;
    }
}
class WashingMachine extends Appliance {
    private $capacity;
    public function __construct($model, $capacity) {
        parent::__construct($model);
        $this->capacity = $capacity;
    }
    public function getCapacity() {
        return $this->capacity;
    }
}
class Television extends Appliance {
    private $diagonal;
    public function setDiagonal($diagonal) {
        $this->diagonal = $diagonal;
    }
    public function getDiagonal() {
        return $this->diagonal;
    }
}
$w = new WashingMachine("Model A", 8);
$w->setPower(2000);
$t = new Television("Model B");
$t->setPower(120);
$t->setDiagonal(55);
echo $w->getModel() . " " . $w->getPower()
     . " " . $w->getCapacity() . "\n";
echo $t->getModel() . " " . $t->getPower()
     . " " . $t->getDiagonal() . "\n";
?>
