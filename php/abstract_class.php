<?php

abstract class Animal {

    abstract public function sound();

}

class Dog extends Animal {

    public function sound() {

        echo "Dog barks";

    }

}

class Cat extends Animal {

    public function sound() {

        echo "Cat meows";

    }

}

$dog = new Dog();

$cat = new Cat();

$dog->sound();

echo "<br>";

$cat->sound();

?>