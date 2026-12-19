<?php

class Books {
    public $Title;
    public $Author;
    public $Price;

    public function __construct($Title, $Author, $Price) {
        $this->Title = $Title;
        $this->Author = $Author;
        $this->Price = $Price;
    }

    public function show_books() {
        echo "Книга: " . $this->Title . ", "
            . $this->Author . ", "
            . $this->Price . " лв.";
    }
}

$book = new Books("PHP and MySQL", "Иван Иванов", 12);
$book->show_books();

?>
