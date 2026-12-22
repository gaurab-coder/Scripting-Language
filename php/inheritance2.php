// Write a PHP program to demonstrate inheritance using a parent class Book.
// two child classes TextBook and ReferenceBook, with their respective properties and display methods.
<?php

// Parent class
class Book {

    public $title;
    public $author;
    public $price;

    function __construct($title, $author, $price) {

        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    function displayBookDetails() {

        echo "Title: " . $this->title . "<br>";
        echo "Author: " . $this->author . "<br>";
        echo "Price: " . $this->price . "<br>";
    }
}

// Child class 1
class TextBook extends Book {

    public $subject;

    function __construct($title, $author, $price, $subject) {

        parent::__construct($title, $author, $price);

        $this->subject = $subject;
    }

    function displayDetails() {

        echo "<h3>Text Book Details</h3>";

        $this->displayBookDetails();

        echo "Subject: " . $this->subject . "<br>";
    }
}

// Child class 2
class ReferenceBook extends Book {

    public $edition;

    function __construct($title, $author, $price, $edition) {

        parent::__construct($title, $author, $price);

        $this->edition = $edition;
    }

    function displayDetails() {

        echo "<h3>Reference Book Details</h3>";

        $this->displayBookDetails();

        echo "Edition: " . $this->edition . "<br>";
    }
}

// Create objects
$book1 = new TextBook(
    "Computer Science",
    "James",
    800,
    "Programming"
);

$book2 = new ReferenceBook(
    "PHP Guide",
    "John",
    1200,
    "Second"
);

// Display details
$book1->displayDetails();

echo "<hr>";

$book2->displayDetails();

?>