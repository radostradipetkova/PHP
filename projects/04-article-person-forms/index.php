<?php

class Article {
    public $Title;
    public $Author;
    public $Description;

    public function __construct($Title, $Author, $Description) {
        $this->Title = $Title;
        $this->Author = $Author;
        $this->Description = $Description;
    }

    public function show_article() {
        echo "Title: " . htmlspecialchars($this->Title) . "<br>";
        echo "Author: " . htmlspecialchars($this->Author) . "<br>";
        echo "Description: " . htmlspecialchars($this->Description);
    }
}

class Person {
    public $first_name;
    public $last_name;
    public $email;

    public function __construct($first_name, $last_name, $email) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
    }

    public function show_person() {
        echo "Name: " . htmlspecialchars($this->first_name) . " "
            . htmlspecialchars($this->last_name) . "<br>";
        echo "Email: " . htmlspecialchars($this->email);
    }
}

?>

<form method="post">
    Create article's description:
    <input type="submit" name="create_article" value="Create Article">
    <br>
    Create Person's description:
    <input type="submit" name="create_person" value="Create Person">
</form>

<?php if (isset($_POST["create_article"])) { ?>

    <form method="post">
        Title: <input type="text" name="title" required><br>
        Author: <input type="text" name="author" required><br>
        Description: <input type="text" name="description" required><br>
        <input type="submit" name="show_article" value="Create and Show">
    </form>

<?php } elseif (isset($_POST["create_person"])) { ?>

    <form method="post">
        First name: <input type="text" name="first_name" required><br>
        Last name: <input type="text" name="last_name" required><br>
        Email: <input type="email" name="email" required><br>
        <input type="submit" name="show_person" value="Create and Show">
    </form>

<?php
} elseif (isset($_POST["show_article"], $_POST["title"],
    $_POST["author"], $_POST["description"])) {

    $article = new Article($_POST["title"], $_POST["author"],
        $_POST["description"]);
    $article->show_article();

} elseif (isset($_POST["show_person"], $_POST["first_name"],
    $_POST["last_name"], $_POST["email"])) {

    $person = new Person($_POST["first_name"], $_POST["last_name"],
        $_POST["email"]);
    $person->show_person();
}
?>
