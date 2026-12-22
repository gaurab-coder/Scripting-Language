<?php

// Parent class
class Vehicle {

    public function rent() {
        echo "Vehicle rental price is Rs. 1000 per day.";
    }

}

// Child class 1
class Car extends Vehicle {

    public function rent() {
        echo "Car rental price is Rs. 3000 per day.";
    }

}

// Child class 2
class Bike extends Vehicle {

    public function rent() {
        echo "Bike rental price is Rs. 1000 per day.";
    }

}

// Creating objects
$obj1 = new Car();
$obj2 = new Bike();

// Calling methods
$obj1->rent();

echo "<br>";

$obj2->rent();

?>