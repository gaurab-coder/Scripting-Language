<?php

class Employee {

    public function salary() {
        echo "Employee salary is Rs. 20000";
    }

}

class Manager extends Employee {

    // Overriding parent method
    public function salary() {
        echo "Manager salary is Rs. 50000";
    }

}

// Creating object
$obj = new Manager();

// Calling method
$obj->salary();

?>