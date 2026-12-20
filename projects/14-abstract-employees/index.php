<?php
abstract class Employee {
    protected $name;
    protected $rate;
    public function __construct($name, $rate) {
        $this->name = $name;
        $this->rate = $rate;
    }
    abstract public function salary();
    public function show() {
        echo $this->name . ": " . $this->salary() . "\n";
    }
}
class FullTime extends Employee {
    private $bonus;
    public function __construct($name, $rate, $bonus) {
        parent::__construct($name, $rate);
        $this->bonus = $bonus;
    }
    public function salary() {
        return $this->rate + $this->bonus;
    }
}
class PartTime extends Employee {
    private $hours;
    public function __construct($name, $rate, $hours) {
        parent::__construct($name, $rate);
        $this->hours = $hours;
    }
    public function salary() {
        return $this->rate * $this->hours;
    }
}
$a = new FullTime("Ivan", 1500, 200);
$b = new PartTime("Maria", 15, 80);
$a->show();
$b->show();
?>
