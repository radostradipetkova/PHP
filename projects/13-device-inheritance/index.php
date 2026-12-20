<?php
class Device {
    protected $brand;
    protected $price;
    public function __construct($brand, $price) {
        $this->brand = $brand;
        $this->price = $price;
    }
    public function setPrice($price) {
        $this->price = $price;
    }
    public function getPrice() {
        return $this->price;
    }
    public function getBrand() {
        return $this->brand;
    }
}
class Phone extends Device {
    private $storage;
    public function __construct($brand, $price, $storage) {
        parent::__construct($brand, $price);
        $this->storage = $storage;
    }
    public function getStorage() {
        return $this->storage;
    }
}
class Laptop extends Device {
    private $ram;
    public function setRam($ram) {
        $this->ram = $ram;
    }
    public function getRam() {
        return $this->ram;
    }
}
$p = new Phone("Samsung", 800, 128);
$l = new Laptop("Lenovo", 1200);
$l->setRam(16);
$l->setPrice(1100);
echo $p->getBrand() . " " . $p->getPrice()
     . " " . $p->getStorage() . "\n";
echo $l->getBrand() . " " . $l->getPrice()
     . " " . $l->getRam() . "\n";
?>
