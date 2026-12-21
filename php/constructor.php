<?php

class Student {

    public $name;
    public $age;

    // Constructor
    public function __construct($n, $a) {
        $this->name = $n;
        $this->age = $a;
    }

    // Display function
    public function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age;
    }

}

// Creating object
$obj = new Student("Ram", 20);

// Calling display function
$obj->display();

?>