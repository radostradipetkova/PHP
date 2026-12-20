<form method="post">
    Наименование: <input name="name" required><br>
    Производител: <input name="manufacturer" required><br>
    Цена: <input type="number" step="0.01" name="price" required><br>
    Количество: <input type="number" name="quantity" required><br>
    <input type="submit" name="add" value="Добави">
</form>

<form method="post">
    Максимална цена:
    <input type="number" step="0.01" name="max_price" required>
    <input type="submit" name="search" value="Търси">
</form>

<form method="post">
    Наименование: <input name="medicine" required>
    <input type="submit" name="update" value="Добави 20 броя">
</form>

<form method="post">
    <input type="submit" name="delete" value="Изтрий неналичните">
</form>

<?php

require "config.php";

$sql = "SELECT * FROM medicines";

if (isset($_POST["add"])) {
    $name = $_POST["name"];
    $manufacturer = $_POST["manufacturer"];
    $price = (float) $_POST["price"];
    $quantity = (int) $_POST["quantity"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO medicines (name, manufacturer, price, quantity)
        VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssdi",
        $name, $manufacturer, $price, $quantity);

    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["search"])) {

    $max = (float) $_POST["max_price"];
    $sql = "SELECT * FROM medicines WHERE price <= $max";

} elseif (isset($_POST["update"])) {

    $medicine = $_POST["medicine"];

    $stmt = mysqli_prepare($conn, "UPDATE medicines
        SET quantity = quantity + 20 WHERE name = ?");

    mysqli_stmt_bind_param($stmt, "s", $medicine);
    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["delete"])) {

    mysqli_query($conn, "DELETE FROM medicines WHERE quantity = 0");
}

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>
