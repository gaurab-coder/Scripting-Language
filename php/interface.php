<?php

// Create interface
interface Shape {

    public function calculateArea();

}

// Circle class
class Circle implements Shape {

    public $radius;

    function __construct($radius) {
        $this->radius = $radius;
    }

    public function calculateArea() {

        return 3.14 * $this->radius * $this->radius;

    }
}

// Square class
class Square implements Shape {

    public $side;

    function __construct($side) {
        $this->side = $side;
    }

    public function calculateArea() {

        return $this->side * $this->side;

    }
}

// Triangle class
class Triangle implements Shape {

    public $base;
    public $height;

    function __construct($base, $height) {

        $this->base = $base;
        $this->height = $height;

    }

    public function calculateArea() {

        return 0.5 * $this->base * $this->height;

    }
}

// Create objects
$c = new Circle(5);

$s = new Square(4);

$t = new Triangle(6, 8);

// Display areas
echo "Area of Circle: " . $c->calculateArea();

echo "<br>";

echo "Area of Square: " . $s->calculateArea();

echo "<br>";

echo "Area of Triangle: " . $t->calculateArea();

?>