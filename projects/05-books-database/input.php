<form method="post">
    Заглавие: <input type="text" name="title" required><br>
    Автор: <input type="text" name="author" required><br>
    Издателство: <input type="text" name="publisher" required><br>
    Година: <input type="number" name="year" required><br>
    <input type="submit" name="submit" value="Въведи">
</form>

<?php

if (isset($_POST["submit"])) {
    require "config.php";

    $title = $_POST["title"];
    $author = $_POST["author"];
    $publisher = $_POST["publisher"];
    $year = (int) $_POST["year"];

    $sql = "INSERT INTO books (title, author, publisher, year)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sssi",
        $title, $author, $publisher, $year);

    mysqli_stmt_execute($stmt);

    echo "Книгата е добавена!";

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

?>

<a href="index.php">Обратно към книгите</a>
