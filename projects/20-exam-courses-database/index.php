<form method="post">
    Курс: <input type="text" name="title" required><br>
    Преподавател: <input type="text" name="teacher" required><br>
    Часове: <input type="number" name="hours" required><br>
    Цена: <input type="number" step="0.01" name="price" required><br>
    <input type="submit" name="add" value="Запис">
    <input type="reset" value="Отказ">
</form>
<form method="post">
    Макс. цена: <input type="number" step="0.01" name="max" required><br>
    <input type="submit" name="search" value="Търси">
</form>
<form method="post">
    <input type="submit" name="update" value="Редактирай">
    <input type="submit" name="delete" value="Изтрий">
</form>
<?php
require "config.php";
$sql = "SELECT * FROM courses";
if (isset($_POST["add"])) {
    $title = $_POST["title"];
    $teacher = $_POST["teacher"];
    $hours = (int) $_POST["hours"];
    $price = (float) $_POST["price"];
    $stmt = mysqli_prepare($conn,
        "INSERT INTO courses (title, teacher, hours, price)
         VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssid",
        $title, $teacher, $hours, $price);
    mysqli_stmt_execute($stmt);
} elseif (isset($_POST["search"])) {
    $max = (float) $_POST["max"];
    $sql = "SELECT * FROM courses WHERE price <= $max";
} elseif (isset($_POST["update"])) {
    mysqli_query($conn, "UPDATE courses SET teacher = 'Иван Иванов'
        WHERE title = 'PHP'");
} elseif (isset($_POST["delete"])) {
    mysqli_query($conn, "DELETE FROM courses WHERE hours < 20");
}
$result = mysqli_query($conn, $sql);
require "table.php";
mysqli_close($conn);
?>
