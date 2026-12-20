<?php
abstract class Subscription {
    protected $name;
    protected $price;
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }
    public function getName() {
        return $this->name;
    }
    abstract public function cost();
}
class AnnualSubscription extends Subscription {
    private $discount;
    public function __construct($name, $price, $discount) {
        parent::__construct($name, $price);
        $this->discount = $discount;
    }
    public function getDiscount() {
        return $this->discount;
    }
    public function cost() {
        return $this->price * 12 * (1 - $this->discount / 100);
    }
}
class MonthlySubscription extends Subscription {
    private $months;
    public function setMonths($months) {
        $this->months = $months;
    }
    public function getMonths() {
        return $this->months;
    }
    public function cost() {
        return $this->price * $this->months;
    }
}
$a = new AnnualSubscription("Ivan", 20, 10);
$m = new MonthlySubscription("Maria", 25);
$m->setMonths(3);
echo $a->getName() . " " . $a->getDiscount()
     . "% " . $a->cost() . "\n";
echo $m->getName() . " " . $m->getMonths()
     . " " . $m->cost() . "\n";
?>
