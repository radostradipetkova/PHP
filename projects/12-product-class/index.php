<?php
class Product {
    private $name;
    private $price;
    private $quantity;

    public function __construct($name, $price, $quantity) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function totalPrice() {
        return $this->price * $this->quantity;
    }

    public function show() {
        echo $this->name . ": " . $this->totalPrice() . "\n";
    }
}

$p1 = new Product("Book", 12, 3);
$p2 = new Product("Pen", 2, 5);
$p1->show();
$p2->show();
?>
