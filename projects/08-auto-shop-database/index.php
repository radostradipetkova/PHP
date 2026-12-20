<form method="post">
    Марка: <input name="brand" required><br>
    Модел: <input name="model" required><br>
    Година: <input type="number" name="year" required><br>

    Гориво:
    <input type="radio" name="fuel" value="Petrol" required> Бензин
    <input type="radio" name="fuel" value="Diesel"> Дизел
    <input type="radio" name="fuel" value="Hybrid"> Хибрид<br>

    Цена: <input type="number" step="0.01" name="price" required><br>
    <input type="submit" name="add" value="Добави">
</form>

<form method="post">
    <input type="submit" name="search" value="След 2015">
    <input type="submit" name="update" value="Намаление">
    <input type="submit" name="delete" value="Изтрий преди 2000">
</form>

<?php

require "config.php";

$sql = "SELECT * FROM cars";

if (isset($_POST["add"])) {
    $brand = $_POST["brand"];
    $model = $_POST["model"];
    $year = (int) $_POST["year"];
    $fuel = $_POST["fuel"];
    $price = (float) $_POST["price"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO cars (brand, model, year, fuel_type, price)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssisd",
        $brand, $model, $year, $fuel, $price);

    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["search"])) {

    $sql = "SELECT * FROM cars WHERE year > 2015";

} elseif (isset($_POST["update"])) {

    mysqli_query($conn, "UPDATE cars
        SET price = price * 0.9 WHERE brand = 'Citroen'");

} elseif (isset($_POST["delete"])) {

    mysqli_query($conn, "DELETE FROM cars WHERE year < 2000");
}

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>
