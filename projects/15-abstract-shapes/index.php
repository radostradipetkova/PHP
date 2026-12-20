<?php
abstract class Shape {
    protected $color;
    public function __construct($color) {
        $this->color = $color;
    }
    public function getColor() {
        return $this->color;
    }
    abstract public function area();
    abstract public function perimeter();
}
class Rectangle extends Shape {
    private $width;
    private $height;
    public function __construct($color, $width, $height) {
        parent::__construct($color);
        $this->width = $width;
        $this->height = $height;
    }
    public function area() {
        return $this->width * $this->height;
    }
    public function perimeter() {
        return 2 * ($this->width + $this->height);
    }
}
class Square extends Shape {
    private $side;
    public function __construct($color, $side) {
        parent::__construct($color);
        $this->side = $side;
    }
    public function area() {
        return $this->side * $this->side;
    }
    public function perimeter() {
        return 4 * $this->side;
    }
}
$r = new Rectangle("red", 5, 3);
$s = new Square("blue", 4);
echo $r->getColor() . " " . $r->area()
     . " " . $r->perimeter() . "\n";
echo $s->getColor() . " " . $s->area()
     . " " . $s->perimeter() . "\n";
?>
