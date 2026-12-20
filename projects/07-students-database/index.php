<form method="post">
    Факултетен номер:
    <input type="text" name="fn" required><br>

    Име:
    <input type="text" name="first_name" required><br>

    Фамилия:
    <input type="text" name="last_name" required><br>

    Специалност:
    <input type="text" name="specialty" required><br>

    Успех:
    <input type="number" step="0.01" name="grade" required><br>

    <input type="submit" name="add" value="Добави">
</form>

<form method="post">
    <input type="submit" name="search" value="Успех над 5">
    <input type="submit" name="update" value="Промени специалност">
    <input type="submit" name="delete" value="Изтрий">
</form>

<?php

require "config.php";

$sql = "SELECT * FROM students";

if (isset($_POST["add"])) {

    $fn = $_POST["fn"];
    $first = $_POST["first_name"];
    $last = $_POST["last_name"];
    $specialty = $_POST["specialty"];
    $grade = (float) $_POST["grade"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO students VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssssd",
        $fn, $first, $last, $specialty, $grade);

    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["search"])) {

    $sql = "SELECT * FROM students WHERE grade > 5";

} elseif (isset($_POST["update"])) {

    mysqli_query($conn, "UPDATE students
        SET specialty = 'КСТ'
        WHERE specialty = 'СИТ'");

} elseif (isset($_POST["delete"])) {

    mysqli_query($conn, "DELETE FROM students
        WHERE grade < 3");
}

$result = mysqli_query($conn, $sql);

require "table.php";

mysqli_close($conn);

?>
