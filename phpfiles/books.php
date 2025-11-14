<?php

//Lab 8 Keyan, Jenna, Joshua, Ahmed
class Book {
    public $title;
    public $author;
    private $price;
    const CATEGORY = "Literature";
    public static $count = 0;

    function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
        $this->price = 0;
        Book::$count++;
        echo "Book created: {$this->title} by {$this->author}<br>";
    }

    function __destruct() {
        echo "Book {$this->title} is destroyed<br>";
    }

    function getDetails() {
        return "{$this->title}, {$this->author}, Price: ${$this->price}";
    }
    
    function getPrice() {
        return $this->price;
    }

    function setPrice($price) {
        $this->price = $price;
    }
 
    static function getCount() {
        return Book::$count;
    }
}

$book1 = new Book("Scarface", "Tony Montana");
$book1->setPrice(24.99);

$book2 = new Book("Limitless", "Bradley Cooper");
$book2->setPrice(18.99);

echo "<h3>Book Details:</h3>";
echo $book1->getDetails() . "<br>";
echo $book2->getDetails() . "<br>";
echo "Category: " . Book::CATEGORY . "<br>";
echo "Total Books created: " . Book::getCount() . "<br><br>";

class Textbook extends Book {
    public $subject;

    function __construct($title, $author, $subject) {
        parent::__construct($title, $author);
        $this->subject = $subject;
    }

    function getDetails() {
        return "{$this->title} by {$this->author}, Subject: {$this->subject}, Price: ${$this->getPrice()}";
    }
}

$textbook = new Textbook("Calculus 3", "Paul's Notes", "Math");
$textbook->setPrice(150.00);

echo "<h3>Textbook Details:</h3>";
echo $textbook->getDetails() . "<br>";
echo "Total for all Books: " . Book::getCount() . "<br>";
?>
