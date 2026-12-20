<form method="post">
    Заглавие: <input type="text" name="title" required><br>
    Режисьор: <input type="text" name="director" required><br>
    Киностудио: <input type="text" name="studio" required><br>
    Година: <input type="number" name="year" required><br>
    <input type="submit" name="add" value="Запис">
    <input type="reset" value="Отказ">
</form>
<form method="post">
    <input type="submit" name="search" value="Търси">
</form>
<form method="post">
    <input type="submit" name="update" value="Редактирай">
    <input type="submit" name="delete" value="Изтрий">
</form>
<?php
require "config.php";
$sql = "SELECT * FROM films";
if (isset($_POST["add"])) {
    $title = $_POST["title"];
    $director = $_POST["director"];
    $studio = $_POST["studio"];
    $year = (int) $_POST["year"];
    $stmt = mysqli_prepare($conn,
        "INSERT INTO films (title, director, studio, year)
         VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi",
        $title, $director, $studio, $year);
    mysqli_stmt_execute($stmt);
} elseif (isset($_POST["search"])) {
    $sql = "SELECT * FROM films WHERE year > 2015";
} elseif (isset($_POST["update"])) {
    mysqli_query($conn, "UPDATE films SET studio = 'Студио Б'
        WHERE studio = 'Студио А'");
} elseif (isset($_POST["delete"])) {
    mysqli_query($conn, "DELETE FROM films WHERE year < 2000");
}
$result = mysqli_query($conn, $sql);
require "table.php";
mysqli_close($conn);
?>
