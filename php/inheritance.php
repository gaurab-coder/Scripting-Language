
<?php

class Employee
{
    public function salary()
    {
        echo "Employee salary is Rs. 20000";
    }
}

class Manager extends Employee
{
    public function bonus()
    {
        echo "<br>Manager bonus is Rs. 5000";
    }
}

$obj = new Manager();

$obj->salary();
$obj->bonus();

?>
