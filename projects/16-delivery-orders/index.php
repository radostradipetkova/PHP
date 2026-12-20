<?php
abstract class Delivery {
    protected $weight;
    public function __construct($weight) {
        $this->weight = $weight;
    }
    abstract public function cost();
}
class StandardDelivery extends Delivery {
    private $distance;
    public function __construct($weight, $distance) {
        parent::__construct($weight);
        $this->distance = $distance;
    }
    public function cost() {
        return $this->weight * 2 + $this->distance * 0.1;
    }
}
class ExpressDelivery extends Delivery {
    private $surcharge;
    public function __construct($weight, $surcharge) {
        parent::__construct($weight);
        $this->surcharge = $surcharge;
    }
    public function cost() {
        return $this->weight * 4 + $this->surcharge;
    }
}
class DeliveryList {
    private $max;
    private $items = array();
    public function __construct($max) {
        $this->max = $max;
    }
    public function add(Delivery $item) {
        if (count($this->items) < $this->max) {
            $this->items[] = $item;
        }
    }
    public function remove() {
        if (count($this->items) > 0) {
            array_pop($this->items);
        }
    }
    public function totalCost() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->cost();
        }
        return $sum;
    }
}
$list = new DeliveryList(2);
$list->add(new StandardDelivery(5, 100));
$list->add(new ExpressDelivery(3, 5));
echo $list->totalCost() . "\n";
$list->remove();
echo $list->totalCost() . "\n";
?>
