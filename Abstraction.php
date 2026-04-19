<?php
abstract class Shape {
    abstract public function area();
}

class Rectangle extends Shape {
    private $width;
    private $height;

    function __construct($w, $h) {
        $this->width = $w;
        $this->height = $h;
    }

    public function area() {
        return $this->width * $this->height;
    }
}

$r = new Rectangle(5, 10);
echo "Area: " . $r->area();
?>

<!-- Hide Implementation
Use abstract class
Forces child class to implement method -->